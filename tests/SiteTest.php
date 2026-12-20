<?php
namespace Blog\Tests;

use Blog\Core\Auth;
use Blog\Models\UserModel;
use PDO;
use PHPUnit\Framework\TestCase;

/** Drives the real site over HTTP, against the test database. */
class SiteTest extends TestCase
{
    private const PASSWORD = 'test-password';
    /** @var resource */
    private static $server;
    private static string $log;
    private static string $temp;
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
        // Its own temp folder, so failed logins counted here don't mix with the real site's or an earlier run's.
        self::$temp = sys_get_temp_dir() . '/blog_test_' . bin2hex(random_bytes(6));
        mkdir(self::$temp);

        $address = parse_url(ROOT, PHP_URL_HOST) . ':' . parse_url(ROOT, PHP_URL_PORT);
        if (@stream_socket_client("tcp://$address", timeout: 1)) {
            self::fail("$address is already in use. Set BLOG_TEST_PORT to a free port.");
        }
        self::$server = proc_open(
            [PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=-1', '-d', 'disable_functions=mail', '-S', $address, '-t', dirname(__DIR__), __DIR__ . '/router.php'],
            [['pipe', 'r'], ['file', self::$log, 'a'], ['file', self::$log, 'a']],
            $pipes,
            null,
            ['TMP' => self::$temp, 'TEMP' => self::$temp, 'TMPDIR' => self::$temp] + getenv()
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
        array_map('unlink', glob(self::$temp . '/*'));
        @rmdir(self::$temp);
    }

    protected function setUp(): void
    {
        self::$db->exec('DELETE FROM accounts; DELETE FROM category;');
        $add = self::$db->prepare("INSERT INTO accounts (id, name, email, pass, gender, bio, status, email_verified_at) VALUES (?, ?, ?, ?, 'male', '', ?, NOW())");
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
        foreach (['overview', 'history', 'saved', 'profile', 'settings', 'help', 'users', 'account'] as $page) {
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
        foreach (['overview', 'users', 'news', 'history', 'history?tab=commented', 'saved', 'profile', 'settings', 'help', 'Author?id=1', "SinglePost?post_id=$id"] as $page) {
            $this->assertSame(200, $this->get($page)['status'], $page);
        }
    }

    // ── Sign-up, confirmation and password reset ──

    public function testNewMemberMustConfirmAddressBeforePosting(): void
    {
        $id = $this->addPost('Hello');
        $this->assertSame(ROOT . 'Login?msg=verify_email', $this->signUp(['email' => 'cat@example.com'])['location']);
        $this->assertSame('user', $this->value("SELECT status FROM accounts WHERE name = 'Cat'"));
        $this->login('cat');
        $this->assertStringContainsString('Send a new link', $this->get('news')['body']);

        $refused = ROOT . 'settings?msg=verify_needed';
        $this->assertSame($refused, $this->publish('Too early')['location']);
        $this->assertSame($refused, $this->post("SinglePost?action=comment&post_id=$id", ['csrf_token' => $this->token("SinglePost?post_id=$id"), 'body' => 'x'])['location']);

        $link = Auth::verifyLink($this->user('cat'));
        $this->assertSame(400, $this->get($this->path(str_replace('token=', 'token=0', $link)))['status']);
        $this->assertSame(ROOT . 'settings?msg=email_verified', $this->get($this->path($link))['location']);
        $this->publish('Now it works');
        $this->assertSame(['Now it works', 'Hello'], $this->titles('news'));
    }

    public function testSignUpRejectsBadInput(): void
    {
        foreach ([
            ['email' => 'ann@example.com'],
            ['name' => 'Ann', 'email' => 'new@example.com'],
            ['password' => 'short'],
            ['name' => str_repeat('x', 51)],
            ['bio' => str_repeat('x', 226)],
            ['email' => 'not an email'],
        ] as $fields) {
            $this->assertStringContainsString('alert-danger', $this->signUp($fields)['body'], json_encode($fields));
        }
        $this->assertSame(3, (int) $this->value('SELECT COUNT(*) FROM accounts'));
    }

    public function testPasswordResetLinkWorksOnce(): void
    {
        $path = $this->path(Auth::resetLink($this->user('ann')));
        parse_str(parse_url($path, PHP_URL_QUERY), $link);
        $fields = $link + ['csrf_token' => $this->token($path), 'password' => 'brand-new-pass', 'password_confirm' => 'different-pass'];

        $this->assertStringContainsString('do not match', $this->post('ResetPassword', $fields)['body']);
        $fields['password_confirm'] = 'brand-new-pass';
        $this->assertSame(ROOT . 'Login?msg=password_reset', $this->post('ResetPassword', $fields)['location']);
        $this->assertTrue(password_verify('brand-new-pass', $this->value('SELECT pass FROM accounts WHERE id = 1')));
        $this->assertSame(400, $this->get($path)['status']);
    }

    public function testForgotPasswordDoesNotRevealAccounts(): void
    {
        $known = uniqid() . '@example.com';
        self::$db->exec("UPDATE accounts SET email = '$known' WHERE id = 1");
        foreach ([$known, uniqid() . '@example.com'] as $email) {
            $this->assertStringContainsString('If an account uses that address', $this->post('ForgotPassword', ['email' => $email, 'csrf_token' => $this->token('ForgotPassword')])['body']);
        }
    }

    // ── Own account ──

    public function testEmailChangesOnlyThroughTheLink(): void
    {
        $this->login('ann');
        $this->assertStringContainsString('email_wrong_password', $this->account('change_email', ['email' => 'new@example.com', 'current_pass' => 'wrong'])['location']);
        $this->assertStringContainsString('email_taken', $this->account('change_email', ['email' => 'bob@example.com'])['location']);
        // Mail is switched off in the tests, so the request is refused and nothing changes.
        $this->assertStringContainsString('email_failed', $this->account('change_email', ['email' => 'new@example.com'])['location']);
        $this->assertSame('ann@example.com', $this->value('SELECT email FROM accounts WHERE id = 1'));

        $path = $this->path(Auth::emailChangeLink($this->user('ann'), 'new@example.com'));
        $this->assertSame(400, $this->get(str_replace('new%40', 'evil%40', $path))['status']);
        $this->assertStringContainsString('email_verified', $this->get($path)['location']);
        $this->assertSame('new@example.com', $this->value('SELECT email FROM accounts WHERE id = 1'));
        $this->assertSame(400, $this->get($path)['status']);
    }

    public function testDeletingAnAccountRemovesEverythingInIt(): void
    {
        $this->login('ann');
        $this->publish('Mine', ['img' => $this->png()]);
        $image = $this->value('SELECT image_name FROM posts');
        $mine = (int) $this->value('SELECT id FROM posts');
        $other = $this->addPost('Not mine', user: 2);
        $this->addComment($mine, 2, 'on mine');
        $this->addComment($other, 1, 'by me');
        self::$db->exec("INSERT INTO likes (post_id, user_id) VALUES ($mine, 2), ($other, 1), ($other, 2)");

        $this->assertStringContainsString('delete_wrong_password', $this->account('delete_account', ['current_pass' => 'wrong'])['location']);
        $this->assertSame(ROOT . 'Login?msg=account_deleted', $this->account('delete_account')['location']);

        $this->assertSame(ROOT . 'login', $this->get('settings')['location']);
        $this->assertSame(0, (int) $this->value('SELECT COUNT(*) FROM accounts WHERE id = 1'));
        $this->assertSame('Not mine', $this->value('SELECT GROUP_CONCAT(title) FROM posts'));
        $this->assertSame(0, (int) $this->value('SELECT COUNT(*) FROM comments'));
        $this->assertSame('2', (string) $this->value('SELECT GROUP_CONCAT(user_id) FROM likes'));
        $this->assertFileDoesNotExist(FILELOAD . "Posts/$image");
    }

    public function testLastAdminCannotDeleteTheirAccount(): void
    {
        $this->login('root');
        $this->assertStringContainsString('delete_last_admin', $this->account('delete_account')['location']);
        $this->assertSame(1, (int) $this->value('SELECT COUNT(*) FROM accounts WHERE id = 3'));
    }

    public function testTakenNameIsRefused(): void
    {
        $this->login('ann');
        $response = $this->post('settings', ['csrf_token' => $this->token('settings'), 'action' => 'update_profile', 'name' => 'Bob']);
        $this->assertSame(ROOT . 'settings?msg=name_taken', $response['location']);
    }

    // ── Managing users ──

    public function testBanTakesEffectAtOnceAndCanBeLifted(): void
    {
        $this->login('ann');
        $ann = $this->browser;
        $this->browser = $this->newBrowser();
        $this->login('root');
        $root = $this->browser;
        $this->assertStringContainsString('ann@example.com', $this->get('users?q=ann')['body']);
        $this->assertStringEndsWith('msg=banned', $this->manage('ban', 1));

        $this->browser = $ann;
        $this->assertSame(ROOT . 'login', $this->get('settings')['location']);
        $response = $this->post('login', ['login' => '1', 'user' => 'ann@example.com', 'password' => self::PASSWORD, 'csrf_token' => $this->token('login')]);
        $this->assertSame(403, $response['status']);

        $this->browser = $root;
        $this->assertStringEndsWith('msg=unbanned', $this->manage('unban', 1));
        $this->browser = $ann;
        $this->login('ann');
    }

    public function testRolesChangeAtOnce(): void
    {
        $this->login('ann');
        $ann = $this->browser;
        $this->assertSame(ROOT . 'news', $this->get('users')['location']);
        $this->assertSame(ROOT . 'news', $this->post('users', ['csrf_token' => $this->token('settings'), 'action' => 'promote', 'user_id' => 1])['location']);

        $this->browser = $this->newBrowser();
        $this->login('root');
        $this->assertStringEndsWith('msg=promoted', $this->manage('promote', 1));
        $this->assertStringEndsWith('msg=self', $this->manage('demote', 3));
        $this->assertStringEndsWith('msg=failed', $this->manage('delete', 1));
        $root = $this->browser;

        $this->browser = $ann;
        $this->assertSame(200, $this->get('users')['status']);
        $this->browser = $root;
        $this->assertStringEndsWith('msg=demoted', $this->manage('demote', 1));
        $this->browser = $ann;
        $this->assertSame(ROOT . 'news', $this->get('users')['location']);
        $this->browser = $root;
        $this->assertStringEndsWith('msg=deleted', $this->manage('delete', 1));
        $this->assertSame(2, (int) $this->value('SELECT COUNT(*) FROM accounts'));
    }

    public function testAdminManagesCategoriesAndAdmins(): void
    {
        $this->addPost('Hello');
        $this->login('root');
        $send = fn(array $fields) => $this->post('settings', $fields + ['csrf_token' => $this->token('settings')])['location'];
        $this->assertStringEndsWith('category_created', $send(['action' => 'create_category', 'category_name' => 'Art']));
        $this->assertStringEndsWith('category_exists', $send(['action' => 'create_category', 'category_name' => 'Art']));
        $this->assertStringEndsWith('category_in_use', $send(['action' => 'delete_category', 'category_id' => 1]));
        $this->assertStringEndsWith('category_deleted', $send(['action' => 'delete_category', 'category_id' => 1, 'move_to' => 2]));
        $this->assertSame(2, (int) $this->value('SELECT category_id FROM posts'));
        $this->assertStringEndsWith('admin_created', $send(['action' => 'create_admin', 'name' => 'Eve', 'email' => 'eve@example.com', 'password' => self::PASSWORD]));
        $this->browser = $this->newBrowser();
        $this->login('eve');
        $this->assertSame(200, $this->get('users')['status']);
    }

    // ── Drafts ──

    public function testDraftIsPrivateUntilPublished(): void
    {
        $this->login('ann');
        $this->assertSame(ROOT . 'profile?msg=draft_saved', $this->publish('Secret plan', ['post_blog' => 'draft'])['location']);
        $id = (int) $this->value('SELECT id FROM posts');
        self::$db->exec("UPDATE posts SET created_at = '2020-01-01' WHERE id = $id");
        $ann = $this->browser;
        $this->assertStringContainsString('This is a draft', $this->get("SinglePost?post_id=$id")['body']);

        $public = ['news', 'news?q=Secret', 'Author?id=1', 'feed.xml', 'sitemap.xml'];
        $this->browser = $this->newBrowser();
        $this->login('root');
        $this->assertSame(404, $this->get("SinglePost?post_id=$id")['status']);
        foreach ([...$public, 'overview'] as $page) {
            $body = $this->get($page)['body'];
            $this->assertStringNotContainsString('Secret plan', $body, $page);
            $this->assertStringNotContainsString("post_id=$id", $body, $page);
        }
        $token = $this->token('settings');
        foreach (["news?action=like", "news?action=save", "SinglePost?action=like", "SinglePost?action=comment"] as $path) {
            $this->assertSame(302, $this->post("$path&post_id=$id", ['csrf_token' => $token, 'body' => 'x'])['status'], $path);
            $this->assertSame(302, $this->post("$path&post_id=999999", ['csrf_token' => $token, 'body' => 'x'])['status'], $path);
        }
        $this->assertSame(0, (int) $this->value('SELECT (SELECT COUNT(*) FROM likes) + (SELECT COUNT(*) FROM comments) + (SELECT COUNT(*) FROM saved_posts)'));

        $this->browser = $ann;
        $this->editPost($id, ['title' => 'Still secret']);
        $this->assertSame(1, (int) $this->value('SELECT is_draft FROM posts'));
        $this->editPost($id, ['title' => 'Public plan', 'visibility' => 'publish']);
        $this->assertSame(['Public plan'], $this->titles('news'));
        $this->assertNotSame('2020', $this->value('SELECT YEAR(created_at) FROM posts') . '');
    }

    // ── Lists, author pages and feeds ──

    public function testLongListsAreSplitIntoPages(): void
    {
        for ($i = 1; $i <= 21; $i++) {
            $id = $this->addPost("Post $i");
            self::$db->exec("INSERT INTO likes (post_id, user_id) VALUES ($id, 1)");
            self::$db->exec("INSERT INTO saved_posts (post_id, user_id) VALUES ($id, 1)");
            $this->addComment($id, 1, 'x');
        }
        for ($i = 1; $i <= 24; $i++) {
            $this->addComment($id, 2, "Comment number $i.");
        }
        $this->login('ann');
        foreach (['saved?' => [12, 9], 'history?' => [12, 9], 'history?tab=commented&' => [12, 9]] as $path => $sizes) {
            foreach ($sizes as $i => $size) {
                $this->assertSame($size, substr_count($this->get($path . 'page=' . ($i + 1))['body'], '<article'), $path);
            }
        }
        $this->assertSame(1, substr_count($this->get('profile?page=2')['body'], 'data-title='));
        $first = $this->get("SinglePost?post_id=$id")['body'];
        $this->assertStringContainsString('Comment number 24.', $first);
        $this->assertStringNotContainsString('Comment number 2.', $first);
        $this->assertStringContainsString("cpage=2&amp;post_id=$id#comments", $first);
        $this->assertStringContainsString('Comment number 2.', $this->get("SinglePost?post_id=$id&cpage=2")['body']);
    }

    public function testAuthorPage(): void
    {
        $id = $this->addPost('By Ann');
        $this->addPost('By Bob', user: 2);
        $page = $this->get('Author?id=1')['body'];
        $this->assertStringNotContainsString('ann@example.com', $page);
        $this->assertSame(['By Ann'], $this->titles('Author?id=1'));
        $this->assertSame(404, $this->get('Author?id=999')['status']);

        $this->login('bob');
        $this->assertSame(ROOT . 'Author?id=1', $this->post("news?action=like&post_id=$id&author=1", ['csrf_token' => $this->token('Author?id=1')])['location']);
    }

    public function testTrendingCountsOnlyTheLastWeek(): void
    {
        $old = $this->addPost('Old favourite');
        $new = $this->addPost('Fresh favourite');
        self::$db->exec("INSERT INTO likes (post_id, user_id, created_at) VALUES ($old, 1, NOW() - INTERVAL 8 DAY), ($old, 2, NOW() - INTERVAL 8 DAY), ($new, 1, NOW())");
        self::$db->exec("INSERT INTO saved_posts (post_id, user_id, created_at) VALUES ($old, 1, NOW() - INTERVAL 8 DAY)");
        $trending = strstr($this->get('news')['body'], 'Trending this week');
        $this->assertStringContainsString('Fresh favourite', $trending);
        $this->assertStringNotContainsString('Old favourite', $trending);
    }

    public function testPagesDescribeThemselves(): void
    {
        $id = $this->addPost('Fish & "chips"', content: "Some **bold** <b>text</b>\n\nmore");
        $page = $this->get("SinglePost?post_id=$id")['body'];
        $this->assertStringContainsString('<title>Fish &amp; &quot;chips&quot; — The.Blog</title>', $page);
        $this->assertStringContainsString('<meta name="description" content="Some bold &lt;b&gt;text&lt;/b&gt; more">', $page);
        $this->assertStringContainsString('<link rel="canonical" href="' . ROOT . "SinglePost?post_id=$id\">", $page);
        $this->assertStringContainsString('content="noindex"', $this->get('news?q=x')['body']);

        $feed = simplexml_load_string($this->get('feed.xml')['body']);
        $this->assertSame('Fish & "chips"', (string) $feed->channel->item->title);
        $sitemap = simplexml_load_string($this->get('sitemap.xml')['body']);
        $this->assertCount(4, $sitemap->url);
        $this->assertStringContainsString('Sitemap: ' . ROOT . 'sitemap.xml', $this->get('robots.txt')['body']);
    }

    // ── Helpers ──

    private function signUp(array $fields): array
    {
        return $this->post('SignUp', $fields + ['csrf_token' => $this->token('SignUp'), 'signup' => '1', 'name' => 'Cat', 'email' => 'cat@example.com', 'password' => self::PASSWORD]);
    }

    private function publish(string $title, array $fields = []): array
    {
        return $this->post('news', $fields + ['csrf_token' => $this->token('news'), 'post_blog' => 'publish', 'title' => $title, 'body' => 'Text', 'category_id' => 1]);
    }

    private function account(string $action, array $fields = []): array
    {
        return $this->post('account', $fields + ['csrf_token' => $this->token('settings'), 'action' => $action, 'current_pass' => self::PASSWORD]);
    }

    private function manage(string $action, int $user): string
    {
        return $this->post('users', ['csrf_token' => $this->token('settings'), 'action' => $action, 'user_id' => $user])['location'];
    }

    private function user(string $name): UserModel
    {
        $users = new UserModel();
        return $users->getAboutInfo($users->findByEmail("$name@example.com")->getId());
    }

    /** A link from an email, as the path the other helpers take. */
    private function path(string $link): string
    {
        return substr($link, strlen(ROOT));
    }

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

    private function addPost(string $title, string $content = 'Text', int $category = 1, int $user = 1): int
    {
        self::$db->prepare("INSERT INTO posts (user_id, category_id, title, content, excerpt, image_name) VALUES (?, ?, ?, ?, '', 'default.png')")
            ->execute([$user, $category, $title, $content]);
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
