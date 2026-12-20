<?php
namespace Blog\Tests;

use PDO;
use PHPUnit\Framework\TestCase;

/** Drives the real site over HTTP, against the test database. */
class SiteTest extends TestCase
{
    private const PASSWORD = 'test-password';
    /** @var resource */
    private static $server;
    private static string $log;
    private static PDO $db;
    private static string $hash;
    private static array $imagesBefore;
    private \CurlHandle $browser;

    public static function setUpBeforeClass(): void
    {
        self::$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        self::$hash = password_hash(self::PASSWORD, PASSWORD_BCRYPT, ['cost' => 4]);
        self::$imagesBefore = self::images();
        self::$log = tempnam(sys_get_temp_dir(), 'blog');

        $address = parse_url(ROOT, PHP_URL_HOST) . ':' . parse_url(ROOT, PHP_URL_PORT);
        if (@stream_socket_client("tcp://$address", timeout: 1)) {
            self::fail("$address is already in use. Set BLOG_TEST_PORT to a free port.");
        }
        self::$server = proc_open(
            [PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1', '-S', $address, '-t', dirname(__DIR__), __DIR__ . '/router.php'],
            [['pipe', 'r'], ['file', self::$log, 'a'], ['file', self::$log, 'a']],
            $pipes
        );
        $deadline = microtime(true) + 10;
        while (!@stream_socket_client("tcp://$address", timeout: 1)) {
            if (microtime(true) > $deadline) {
                self::fail('The test server did not start: ' . file_get_contents(self::$log));
            }
            usleep(20000);
        }
    }

    public static function tearDownAfterClass(): void
    {
        if (is_resource(self::$server ?? null)) {
            proc_terminate(self::$server);
            proc_close(self::$server);
        }
        @unlink(self::$log);
    }

    protected function setUp(): void
    {
        self::$db->exec('DELETE FROM accounts; DELETE FROM category;');
        $add = self::$db->prepare("INSERT INTO accounts (id, name, email, pass, gender, bio, status) VALUES (?, ?, ?, ?, 'male', '', ?)");
        $add->execute([1, 'Ann', 'ann@example.com', self::$hash, 'user']);
        $add->execute([2, 'Bob', 'bob@example.com', self::$hash, 'user']);
        $add->execute([3, 'Root', 'root@example.com', self::$hash, 'admin']);
        self::$db->exec("INSERT INTO category (id, name) VALUES (1, 'Tech'), (2, 'Food')");
        $this->browser = $this->newBrowser();
    }

    protected function tearDown(): void
    {
        // Uploads land in the real Posts folder, so take back only what this test added.
        foreach (array_diff(self::images(), self::$imagesBefore) as $image) {
            unlink($image);
        }
    }

    // ── Public reading ──

    public function testVisitorCanReadFeedAndPost(): void
    {
        $id = $this->addPost('Hello world', content: "Some **bold** text\n<script>alert(1)</script>");

        $this->assertStringContainsString('Hello world', $this->get('news')['body']);
        $post = $this->get("SinglePost?post_id=$id");
        $this->assertSame(200, $post['status']);
        $this->assertStringContainsString('<strong>bold</strong>', $post['body']);
        $this->assertStringNotContainsString('<script>alert(1)', $post['body']);
        $this->assertStringContainsString('to leave a comment', $post['body']);
        $this->assertStringNotContainsString('writePostModal"', $this->get('news')['body']);
    }

    public function testVisitorCannotChangeAnything(): void
    {
        $id = $this->addPost('Hello');
        $comment = $this->addComment($id, 1, 'original');
        $token = $this->token('SinglePost?post_id=' . $id);

        $attempts = [
            "news?action=like&post_id=$id" => [],
            "news?action=save&post_id=$id" => [],
            "news?action=delete&post_id=$id" => [],
            'news' => ['post_blog' => '1', 'title' => 'x', 'body' => 'x', 'category_id' => 1],
            "SinglePost?action=like&post_id=$id" => [],
            "SinglePost?action=comment&post_id=$id" => ['body' => 'x'],
            "SinglePost?action=editComment&post_id=$id" => ['comment_id' => $comment, 'body' => 'x'],
            "SinglePost?action=deleteComment&post_id=$id" => ['comment_id' => $comment],
        ];
        foreach ($attempts as $path => $fields) {
            $this->assertSame(ROOT . 'login', $this->post($path, $fields + ['csrf_token' => $token])['location'], $path);
        }
        $this->assertSame([1, 1, 0, 0], array_map(
            fn($table) => (int) $this->value("SELECT COUNT(*) FROM $table"),
            ['posts', 'comments', 'likes', 'saved_posts']
        ));
        $this->assertSame('original', $this->value('SELECT body FROM comments'));
    }

    public function testPrivatePagesStillNeedAnAccount(): void
    {
        foreach (['overview', 'history', 'saved', 'profile', 'settings', 'help'] as $page) {
            $this->assertSame(ROOT . 'login', $this->get($page)['location'], $page);
        }
    }

    public function testMissingPostIs404(): void
    {
        $this->assertSame(404, $this->get('SinglePost?post_id=999999')['status']);
    }

    // ── Pagination ──

    public function testFeedIsSplitIntoPages(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            $this->addPost(sprintf('Post %02d', $i));
        }
        $first = $this->titles('news');
        $second = $this->titles('news?page=2');

        $this->assertCount(10, $first);
        $this->assertSame('Post 12', $first[0]);
        $this->assertSame(['Post 02', 'Post 01'], $second);
        $this->assertSame($second, $this->titles('news?page=50'));
    }

    public function testCategoryAndSearchCoverEveryPage(): void
    {
        $this->addPost('Old soup', category: 2);
        for ($i = 1; $i <= 11; $i++) {
            $this->addPost("Gadget $i");
        }
        $this->assertSame(['Old soup'], $this->titles('news?category=2'));
        $this->assertSame(['Old soup'], $this->titles('news?q=soup'));
        $this->assertSame([], $this->titles('news?q=soup&category=1'));
        $this->assertStringContainsString('news?page=2&amp;q=Gadget&amp;category=1', $this->get('news?q=Gadget&category=1')['body']);
    }

    public function testLikingReturnsToTheSamePage(): void
    {
        $id = $this->addPost('Hello');
        $this->login('ann');
        $response = $this->post("news?action=like&post_id=$id&category=1&page=2", ['csrf_token' => $this->token('news')]);

        $this->assertSame(ROOT . 'news?category=1&page=2', $response['location']);
        $this->assertSame('1', (string) $this->value('SELECT COUNT(*) FROM likes'));
    }

    // ── Changing a post's image ──

    public function testAuthorCanReplaceCover(): void
    {
        $id = $this->addPost('Hello');
        $this->login('ann');

        $this->editPost($id, ['title' => 'New title', 'img' => $this->png()]);
        $first = $this->value("SELECT image_name FROM posts WHERE id = $id");
        $this->assertNotSame('default.png', $first);
        $this->assertFileExists(FILELOAD . "Posts/$first");
        $this->assertFileExists(FILELOAD . 'Posts/default.png');
        $this->assertSame('New title', $this->value("SELECT title FROM posts WHERE id = $id"));

        $this->editPost($id, ['img' => $this->png()]);
        $second = $this->value("SELECT image_name FROM posts WHERE id = $id");
        $this->assertFileExists(FILELOAD . "Posts/$second");
        $this->assertFileDoesNotExist(FILELOAD . "Posts/$first");

        $this->editPost($id, []);
        $this->assertSame($second, $this->value("SELECT image_name FROM posts WHERE id = $id"));
    }

    public function testCoverUsedByAnotherPostIsKept(): void
    {
        $id = $this->addPost('One');
        $this->login('ann');
        $this->editPost($id, ['img' => $this->png()]);
        $shared = $this->value("SELECT image_name FROM posts WHERE id = $id");
        $other = $this->addPost('Two');
        self::$db->exec("UPDATE posts SET image_name = '$shared' WHERE id = $other");

        $this->editPost($id, ['img' => $this->png()]);
        $this->assertFileExists(FILELOAD . "Posts/$shared");
    }

    public function testFakeImageIsRejectedButTextIsSaved(): void
    {
        $id = $this->addPost('Hello');
        $this->login('ann');
        $fake = new \CURLStringFile('<?php echo 1;', 'cover.png', 'image/png');
        $this->editPost($id, ['title' => 'New title', 'img' => $fake]);

        $this->assertStringContainsString('cover was not changed', $this->get('profile')['body']);
        $this->assertSame('default.png', $this->value("SELECT image_name FROM posts WHERE id = $id"));
        $this->assertSame('New title', $this->value("SELECT title FROM posts WHERE id = $id"));
        $this->assertSame(self::$imagesBefore, self::images());
    }

    public function testOthersCannotEditAPost(): void
    {
        $id = $this->addPost('Hello');
        $this->login('bob');
        $this->editPost($id, ['title' => 'Hacked', 'img' => $this->png()]);

        $this->assertSame('Hello', $this->value("SELECT title FROM posts WHERE id = $id"));
        $this->assertSame(self::$imagesBefore, self::images());
    }

    // ── Comment editing ──

    public function testOnlyTheWriterCanEditAComment(): void
    {
        $id = $this->addPost('Hello');
        $comment = $this->addComment($id, 1, 'original');

        foreach (['bob', 'root'] as $other) {
            $this->browser = $this->newBrowser();
            $this->login($other);
            $this->assertStringNotContainsString('Edit comment', $this->get("SinglePost?post_id=$id")['body']);
            $this->editComment($id, $comment, 'hacked');
            $this->assertSame('original', $this->value('SELECT body FROM comments'));
        }

        $this->browser = $this->newBrowser();
        $this->login('ann');
        $this->assertStringContainsString('Edit comment', $this->get("SinglePost?post_id=$id")['body']);
        $this->editComment($id, $comment, '   ');
        $this->assertSame('original', $this->value('SELECT body FROM comments'));
        $this->editComment($id, $comment, 'better words');
        $this->assertSame('better words', $this->value('SELECT body FROM comments'));
    }

    public function testEditingNeedsAValidToken(): void
    {
        $id = $this->addPost('Hello');
        $comment = $this->addComment($id, 1, 'original');
        $this->login('ann');
        $response = $this->post("SinglePost?action=editComment&post_id=$id", ['comment_id' => $comment, 'body' => 'x', 'csrf_token' => 'wrong']);

        $this->assertSame(403, $response['status']);
        $this->assertSame('original', $this->value('SELECT body FROM comments'));
    }

    // ── Existing flows ──

    public function testWriterCanPublishAndDelete(): void
    {
        $this->login('ann');
        $this->post('news', ['csrf_token' => $this->token('news'), 'post_blog' => '1', 'title' => 'Fresh', 'body' => '# Hi', 'excerpt' => 'e', 'category_id' => 1, 'img' => $this->png()]);
        $this->assertSame(['Fresh'], $this->titles('news'));
        $image = $this->value('SELECT image_name FROM posts');
        $this->assertFileExists(FILELOAD . "Posts/$image");

        $id = $this->value('SELECT id FROM posts');
        $this->post("news?action=delete&post_id=$id", ['csrf_token' => $this->token('news')]);
        $this->assertSame([], $this->titles('news'));
        $this->assertFileDoesNotExist(FILELOAD . "Posts/$image");
    }

    public function testSignedInPagesLoad(): void
    {
        $id = $this->addPost('Hello');
        $this->addComment($id, 3, 'nice');
        $this->login('root');
        foreach (['overview', 'news', 'history', 'saved', 'profile', 'settings', 'help', "SinglePost?post_id=$id"] as $page) {
            $this->assertSame(200, $this->get($page)['status'], $page);
        }
    }

    // ── Helpers ──

    private function newBrowser(): \CurlHandle
    {
        $browser = curl_init();
        curl_setopt_array($browser, [CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEFILE => '', CURLOPT_TIMEOUT => 20]);
        return $browser;
    }

    private function get(string $path): array
    {
        curl_setopt($this->browser, CURLOPT_HTTPGET, true);
        return $this->send($path);
    }

    private function post(string $path, array $fields): array
    {
        curl_setopt($this->browser, CURLOPT_POSTFIELDS, $fields);
        return $this->send($path);
    }

    private function send(string $path): array
    {
        curl_setopt($this->browser, CURLOPT_URL, ROOT . $path);
        $body = curl_exec($this->browser);
        $this->assertIsString($body, curl_error($this->browser));
        $this->assertDoesNotMatchRegularExpression('/<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/', $body, $path);
        return [
            'status' => curl_getinfo($this->browser, CURLINFO_RESPONSE_CODE),
            'location' => curl_getinfo($this->browser, CURLINFO_REDIRECT_URL),
            'body' => $body,
        ];
    }

    private function token(string $path): string
    {
        $this->assertSame(1, preg_match('/name="csrf_token" value="(\w+)"/', $this->get($path)['body'], $match), "No form on $path");
        return $match[1];
    }

    private function login(string $name): void
    {
        $response = $this->post('login', ['login' => '1', 'user' => "$name@example.com", 'password' => self::PASSWORD, 'csrf_token' => $this->token('login')]);
        $this->assertSame(302, $response['status'], 'Login failed');
    }

    private function editPost(int $id, array $fields): void
    {
        $this->post('profile', $fields + [
            'csrf_token' => $this->token('profile'),
            'action' => 'update_post',
            'post_id' => $id,
            'title' => 'Title',
            'body' => 'Body',
            'excerpt' => '',
            'category_id' => 1,
        ]);
    }

    private function editComment(int $post, int $comment, string $body): void
    {
        $path = "SinglePost?post_id=$post";
        $this->post("$path&action=editComment", ['csrf_token' => $this->token($path), 'comment_id' => $comment, 'body' => $body]);
    }

    private function titles(string $path): array
    {
        preg_match_all('/<h5 class="pc-title">(.*?)<\/h5>/', $this->get($path)['body'], $matches);
        return $matches[1];
    }

    private function addPost(string $title, string $content = 'Text', int $category = 1): int
    {
        self::$db->prepare("INSERT INTO posts (user_id, category_id, title, content, excerpt, image_name) VALUES (1, ?, ?, ?, '', 'default.png')")
            ->execute([$category, $title, $content]);
        return (int) self::$db->lastInsertId();
    }

    private function addComment(int $post, int $user, string $body): int
    {
        self::$db->prepare("INSERT INTO comments (post_id, user_id, author, body) VALUES (?, ?, 'Someone', ?)")->execute([$post, $user, $body]);
        return (int) self::$db->lastInsertId();
    }

    private function value(string $sql): mixed
    {
        return self::$db->query($sql)->fetchColumn();
    }

    private function png(): \CURLStringFile
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        return new \CURLStringFile($png, 'cover.png', 'image/png');
    }

    private static function images(): array
    {
        return glob(FILELOAD . 'Posts/*');
    }
}
