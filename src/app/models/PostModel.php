<?php
namespace Blog\Models;
use Blog\Core\Model;
use DateTime;
class PostModel extends Model
{
    /**
     * Saves the uploaded cover image ($_FILES['img']) under a random name.
     * Returns [file name, null], [null, user-facing error], or [null, null] when nothing was uploaded.
     */
    private function storeUploadedImage(): array
    {
        if (empty($_FILES["img"]["name"])) {
            return [null, null];
        }
        $targetDir = FILELOAD . "Posts/";
        $max_size = 2 * 1024 * 1024; // 2 MB

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $file = $_FILES["img"];
        if ($file["error"] !== UPLOAD_ERR_OK) {
            return [null, $file["error"] === UPLOAD_ERR_INI_SIZE || $file["error"] === UPLOAD_ERR_FORM_SIZE
                ? "The image is too large (max 2 MB)."
                : "The image could not be uploaded. Please try again."];
        }
        if (!is_uploaded_file($file["tmp_name"]) || $file["size"] > $max_size) {
            return [null, "The image is too large (max 2 MB)."];
        }
        // Detect the real type from file contents; never trust the client-sent MIME or extension.
        $extensions = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/gif' => 'gif',
            'image/webp' => 'webp',
        ];
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($file["tmp_name"]);
        if (!isset($extensions[$mime]) || @getimagesize($file["tmp_name"]) === false) {
            return [null, "Invalid image. Please upload a JPG, PNG, GIF or WebP file."];
        }
        $fileName = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
        if (!move_uploaded_file($file["tmp_name"], $targetDir . $fileName)) {
            return [null, "The image could not be saved. Please try again."];
        }
        return [$fileName, null];
    }

    /** Deletes a cover image from disk unless it is the shared default or another post still uses it. */
    private function removeImageFile(?string $imageName): void
    {
        if (!$imageName || $imageName === 'default.png') {
            return;
        }
        if ($this->get_row("SELECT 1 AS found FROM posts WHERE image_name = :name LIMIT 1", [':name' => $imageName])) {
            return;
        }
        $filePath = FILELOAD . "Posts/" . basename($imageName);
        if (is_file($filePath)) {
            unlink($filePath);
        }
    }

    /** Returns a user-facing error message, or null on success. */
    function createPost(string $title, string $body, string $excerpt, int $category_id, int $user_id): ?string
    {
        [$fileName, $error] = $this->storeUploadedImage();
        if ($error) {
            return $error;
        }
        $fileName ??= "default.png";

        $sql = "INSERT INTO posts (title, content, excerpt, image_name, category_id, user_id) VALUES (:title, :content, :excerpt, :image_name, :category_id, :user_id)";

        $this->get_row(
            $sql,
            [
                ':title' => $title,
                ':content' => $body,
                ':excerpt' => $excerpt,
                ':image_name' => $fileName,
                ':category_id' => $category_id,
                ':user_id' => $user_id,
            ]
        );
        return null;
    }
    function addComment(int $user_id, int $post_id, string $author, string $comment)
    {




        $sql = "INSERT INTO comments (user_id,post_id, author, body) 
            VALUES (:user_id,:post_id, :author, :body)";
        $this->get_row(
            $sql,
            [':user_id' => $user_id, ':post_id' => $post_id, ':author' => $author, ':body' => $comment]

        );

    }
    function setLike(int $user_id, int $post_id)
    {

        $sql = 'INSERT INTO likes(post_id,user_id) VALUES (:post_id,:user_id)';

        $this->get_row(
            $sql,
            [':post_id' => $post_id, ':user_id' => $user_id]

        );
    }
    function toggleLike(int $user_id, int $post_id): void
    {
        if ($this->hasLiked($post_id, $user_id)) {
            $this->get_row(
                'DELETE FROM likes WHERE post_id = :post_id AND user_id = :user_id',
                [':post_id' => $post_id, ':user_id' => $user_id]
            );
        } else {
            $this->setLike($user_id, $post_id);
        }
    }
    function deletePost(int $post_id): void
    {
        $row = $this->get_row("SELECT image_name FROM posts WHERE id = :id", [':id' => $post_id]);
        $imageName = $row ? $row[0]->image_name : null;

        // Child rows and the post go together or not at all; works with or without FK cascades.
        $con = $this->connect();
        $con->beginTransaction();
        try {
            foreach (['likes', 'comments', 'saved_posts'] as $child) {
                $con->prepare("DELETE FROM $child WHERE post_id = :id")->execute([':id' => $post_id]);
            }
            $con->prepare("DELETE FROM posts WHERE id = :id")->execute([':id' => $post_id]);
            $con->commit();
        } catch (\Throwable $e) {
            $con->rollBack();
            throw $e;
        }

        // Remove the file only after the DB delete succeeded.
        $this->removeImageFile($imageName);
    }

    function getComments(int $post_id)
    {

        $sql = 'SELECT * FROM comments WHERE post_id = :post_id ORDER BY created_at DESC';
        $result = $this->get_row(
            $sql,
            [':post_id' => $post_id]

        );
        return $result ? $result : [];

    }

    /** Comments can only be reworded by the person who wrote them. */
    function updateComment(int $comment_id, int $user_id, string $body): void
    {
        $this->get_row(
            "UPDATE comments SET body = :body WHERE id = :id AND user_id = :user_id",
            [':body' => $body, ':id' => $comment_id, ':user_id' => $user_id]
        );
    }

    /**
     * Updates the author's own post, replacing its cover if a new image was uploaded.
     * A bad image does not block the text changes. Returns a user-facing error message, or null.
     */
    function updatePost(int $post_id, int $user_id, string $title, string $body, string $excerpt, int $category_id): ?string
    {
        $post = $this->getPost($post_id);
        if (!$post || (int) $post->getUser_id() !== $user_id) {
            return "You can only edit your own posts.";
        }
        $oldImage = $post->getImgName();
        [$newImage, $error] = $this->storeUploadedImage();

        $this->get_row(
            "UPDATE posts SET title = :title, content = :content, excerpt = :excerpt, category_id = :category_id, image_name = :image_name WHERE id = :id AND user_id = :user_id",
            [':title' => $title, ':content' => $body, ':excerpt' => $excerpt, ':category_id' => $category_id, ':image_name' => $newImage ?? $oldImage, ':id' => $post_id, ':user_id' => $user_id]
        );
        if ($newImage) {
            $this->removeImageFile($oldImage);
        }
        return $error ? "Your text was saved, but the cover was not changed. " . $error : null;
    }

    /** Feed query: posts plus category, author, counts and the viewer's like/save flags in one pass. */
    private const FEED_SQL = "SELECT p.*,
                cat.name AS category_name,
                acc.name AS author_name,
                acc.avatar AS author_avatar,
                acc.avatar_style AS author_avatar_style,
                acc.status AS author_status,
                (SELECT COUNT(*) FROM likes l WHERE l.post_id = p.id) AS like_count,
                (SELECT COUNT(*) FROM comments c WHERE c.post_id = p.id) AS comment_count,
                EXISTS(SELECT 1 FROM likes l2 WHERE l2.post_id = p.id AND l2.user_id = :viewer_like) AS viewer_liked,
                EXISTS(SELECT 1 FROM saved_posts s WHERE s.post_id = p.id AND s.user_id = :viewer_save) AS viewer_saved
            FROM posts p
            LEFT JOIN category cat ON p.category_id = cat.id
            LEFT JOIN accounts acc ON p.user_id = acc.id";

    private const NEWEST_FIRST = " ORDER BY p.created_at DESC, p.id DESC";

    function getPosts(): array
    {
        $viewer = (int) ($_SESSION['id'] ?? 0);
        $result = $this->get_row(self::FEED_SQL . self::NEWEST_FIRST, [':viewer_like' => $viewer, ':viewer_save' => $viewer]);
        return $result ? $result : [];
    }

    /** One page of the feed, optionally narrowed by a search and/or a category. */
    function getFeedPage(string $search, int $category_id, int $limit, int $offset): array
    {
        $viewer = (int) ($_SESSION['id'] ?? 0);
        [$where, $params] = $this->feedFilter($search, $category_id);
        $result = $this->get_row(
            self::FEED_SQL . $where . self::NEWEST_FIRST . " LIMIT $limit OFFSET $offset",
            [':viewer_like' => $viewer, ':viewer_save' => $viewer] + $params
        );
        return $result ? $result : [];
    }

    function countFeed(string $search, int $category_id): int
    {
        [$where, $params] = $this->feedFilter($search, $category_id);
        return (int) $this->get_row("SELECT COUNT(*) AS num FROM posts p" . $where, $params)[0]->num;
    }

    private function feedFilter(string $search, int $category_id): array
    {
        $conditions = [];
        $params = [];
        if ($search !== '') {
            // Titles, excerpts, category names and author names.
            $conditions[] = "(p.title LIKE :q1 OR p.excerpt LIKE :q2
                OR EXISTS(SELECT 1 FROM category sc WHERE sc.id = p.category_id AND sc.name LIKE :q3)
                OR EXISTS(SELECT 1 FROM accounts sa WHERE sa.id = p.user_id AND sa.name LIKE :q4))";
            $like = '%' . addcslashes($search, '\\%_') . '%'; // treat % and _ as ordinary characters
            $params[':q1'] = $params[':q2'] = $params[':q3'] = $params[':q4'] = $like;
        }
        if ($category_id) {
            $conditions[] = "p.category_id = :category";
            $params[':category'] = $category_id;
        }
        return [$conditions ? " WHERE " . implode(" AND ", $conditions) : "", $params];
    }

    /** $feedQuery is carried through each card's buttons so they return to the same feed page. */
    function genPosts(bool $admin = false, ?array $posts = null, array $feedQuery = []): void
    {
        if ($posts === null) {
            $posts = $this->getPosts();
        }

        foreach ($posts as $p) {
            $post_id = $p->getId();
            $actionUrl = fn(string $action) => 'news?' . htmlspecialchars(http_build_query(['action' => $action, 'post_id' => $post_id] + $feedQuery));
            $title = $p->getTitle();
            $post_content = $p->getExcerpt();
            $src = ROOT . "src/public/Posts/" . $p->getImgName();
            $createdAt = new DateTime($p->getCreatedAt());
            $createdAt = $createdAt->format("Y-m-d");
            if (isset($p->like_count)) {
                // Rows from the feed query already carry everything the card needs.
                $likes = (int) $p->like_count;
                $commentCount = (int) $p->comment_count;
                $liked = (bool) $p->viewer_liked;
                $saved = (bool) $p->viewer_saved;
                $category = $p->category_name ?? 'Uncategorized';
                $authorName = $p->author_name ?? 'Unknown';
                $isAuthorAdmin = ($p->author_status ?? null) === 'admin';
                $authorAvatar = \Blog\Core\AvatarHelper::fromRaw($p->author_avatar ?? null, $p->author_avatar_style ?? null);
            } else {
                // Plain post rows (saved/history lists): look the details up per post.
                $likes = $this->getLikesCount($post_id);
                $category = $this->findRow($p->getCategory_id(), 'category')->name ?? 'Uncategorized';
                $commentCount = $this->getCommentsCount($post_id);
                $sessionId = (int) ($_SESSION['id'] ?? 0);
                $liked = $this->hasLiked($post_id, $sessionId);
                $saved = $this->hasSaved($post_id, $sessionId);
                $authorRow = $this->findRow($p->getUser_id(), 'accounts');
                $authorName = $authorRow->name ?? 'Unknown';
                $isAuthorAdmin = isset($authorRow->status) && $authorRow->status === 'admin';
                $authorAvatar = \Blog\Core\AvatarHelper::fromRaw($authorRow->avatar ?? null, $authorRow->avatar_style ?? null);
            }
            $delete = $admin
                ? "<form method=\"POST\" action=\"{$actionUrl('delete')}\" class=\"m-0\">"
                   . \Blog\Core\Csrf::field()
                   . "<button type=\"submit\" class=\"pc-delete-btn text-dark\">
                   <i class=\"ti ti-trash\" aria-hidden=\"true\"></i>
                   Delete</button></form>"
                : '';

            include FILELOAD . "components/post_card.php";
        }
    }
    function getCommentsCount(int $id)
    {

        $sql = "SELECT COUNT(post_id) as num FROM comments where post_id = :id";


        $result = $this->get_row(
            $sql,
            [':id' => $id]

        );
        return $result ? $result[0]->num : false;

    }

    function hasLiked(int $post_id, int $user_id): bool
    {
        $sql = "SELECT 1 AS found FROM likes WHERE post_id = :post_id AND user_id = :user_id";
        $result = $this->get_row($sql, [':post_id' => $post_id, ':user_id' => $user_id]);
        return (bool) $result;
    }

    function hasSaved(int $post_id, int $user_id): bool
    {
        $sql = "SELECT 1 AS found FROM saved_posts WHERE post_id = :post_id AND user_id = :user_id";
        $result = $this->get_row($sql, [':post_id' => $post_id, ':user_id' => $user_id]);
        return (bool) $result;
    }

    function toggleSave(int $post_id, int $user_id): void
    {
        if ($this->hasSaved($post_id, $user_id)) {
            $this->get_row("DELETE FROM saved_posts WHERE post_id = :post_id AND user_id = :user_id", [':post_id' => $post_id, ':user_id' => $user_id]);
        } else {
            $this->get_row("INSERT INTO saved_posts (post_id, user_id) VALUES (:post_id, :user_id)", [':post_id' => $post_id, ':user_id' => $user_id]);
        }
    }

    function getLikesCount(int $id)
    {

        $sql = "SELECT COUNT(post_id) as num FROM likes where post_id = :id";
        $result = $this->get_row(
            $sql,
            [':id' => $id]

        );
        return $result ? $result[0]->num : false;
    }
    function genPost(int $id): void
    {
        $p = $this->getPost($id);
        if ($p === null) {
            return;
        }
        $post_id = $p->getId();
        $title = $p->getTitle();
        $contentHtml = \Blog\Core\PostFormatter::toHtml((string) $p->getContent());
        $src = ROOT . "src/public/Posts/" . $p->getImgName();
        $likes = $this->getLikesCount($p->getId());
        $commentCount = $this->getCommentsCount($p->getId());
        $authorRow = $this->findRow($p->getUser_id(), 'accounts');
        $authorName = $authorRow->name ?? 'Unknown';
        $authorAvatar = \Blog\Core\AvatarHelper::fromRaw($authorRow->avatar ?? null, $authorRow->avatar_style ?? null);
        $liked = $this->hasLiked($p->getId(), (int) ($_SESSION['id'] ?? 0));
        $category = $this->findRow($p->getCategory_id(), 'category')->name ?? 'Uncategorized';
        $date = (new \DateTime($p->getCreatedAt()))->format("M j, Y");
        $wordCount = str_word_count(strip_tags($contentHtml));
        $readTime = max(1, (int) ceil($wordCount / 200));

        include FILELOAD . "components/single_card.php";
    }

    /** First row of $table with this id, or null when the row is missing. */
    private function findRow($id, string $table): ?object
    {
        $rows = $this->findById($id, $table);
        return $rows ? $rows[0] : null;
    }

    function getPost(int $id)
    {

        $sql = "SELECT * FROM posts WHERE id = :id";
        $row = $this->get_row($sql, [':id' => $id]);
        return $row ? $row[0] : null;
    }
    function getSavedPosts(int $user_id): array
    {
        $sql = "SELECT p.* FROM posts p
                INNER JOIN saved_posts sp ON p.id = sp.post_id
                WHERE sp.user_id = :user_id";
        $result = $this->get_row($sql, [':user_id' => $user_id]);
        return $result ? $result : [];
    }



    function getLikedPosts(int $user_id): array
    {


        $sql = "SELECT DISTINCT
                p.id, p.title, p.excerpt, p.content, 
                 p.image_name, p.created_at
            FROM likes
            INNER JOIN posts p ON likes.post_id = p.id
            WHERE likes.user_id = :id";


        $result = $this->get_row($sql, [':id' => $user_id]);
        return $result ? $result : [];
    }

    function getUserCommentPosts(int $user_id): array
    {


        $sql = "SELECT DISTINCT
                p.id, p.title, p.excerpt, p.content, p.image_name, p.created_at
            FROM comments c
            INNER JOIN posts p ON c.post_id = p.id
            WHERE c.user_id = :id
            ORDER BY p.created_at DESC";


        $result = $this->get_row($sql, [':id' => $user_id]);
        return $result ? $result : [];
    }



    function getPostsByUser(int $user_id): array
    {
        $sql = "SELECT p.*, cat.name AS category_name,
                    COUNT(DISTINCT l.user_id) AS like_count,
                    COUNT(DISTINCT c.id) AS comment_count
                FROM posts p
                LEFT JOIN category cat ON p.category_id = cat.id
                LEFT JOIN likes l ON l.post_id = p.id
                LEFT JOIN comments c ON c.post_id = p.id
                WHERE p.user_id = :user_id
                GROUP BY p.id
                ORDER BY p.created_at DESC";
        $result = $this->get_row($sql, [':user_id' => $user_id]);
        return $result ? $result : [];
    }

    function getTrendingPosts(int $days = 7, int $limit = 5): array
    {
        $sql = "SELECT p.*,
                    cat.name AS category_name,
                    acc.name AS author_name,
                    acc.avatar AS author_avatar,
                    acc.avatar_style AS author_avatar_style,
                    (COUNT(DISTINCT l.user_id) + COUNT(DISTINCT c.id) + COUNT(DISTINCT sp.user_id)) AS trend_score
                FROM posts p
                LEFT JOIN likes l ON l.post_id = p.id
                LEFT JOIN comments c ON c.post_id = p.id AND c.created_at >= NOW() - INTERVAL " . (int) $days . " DAY
                LEFT JOIN saved_posts sp ON sp.post_id = p.id
                LEFT JOIN category cat ON p.category_id = cat.id
                LEFT JOIN accounts acc ON p.user_id = acc.id
                GROUP BY p.id
                HAVING trend_score > 0
                ORDER BY trend_score DESC
                LIMIT " . (int) $limit;
        $result = $this->get_row($sql);
        return $result ? $result : [];
    }

    function getUserLikedPostsCount(int $user_id): int
    {

        $stmt = $this->get_row("SELECT COUNT(*) as count FROM likes WHERE user_id = :id", [':id' => $user_id]);
        return $stmt ? (int) $stmt[0]->count : 0;
    }

    // ── Rendering ─────────────────────────────────────────────────────────────────



    function genLikedPosts(int $user_id, bool $admin = false): void
    {
        $this->genPosts($admin, $this->getLikedPosts($user_id));
    }

    function genCommentedPosts(int $user_id, bool $admin = false): void
    {
        $this->genPosts($admin, $this->getUserCommentPosts($user_id));
    }

    private $id;
    private $category_id;
    private $user_id;

    private $title;
    private $content;
    private $excerpt;
    private $author_id;
    private $created_at;
    private ?string $image_name;
    protected $table = 'posts';

    public function getId()
    {
        return $this->id;
    }
    public function getCategory_id()
    {
        return $this->category_id;
    }
    public function getUser_id()
    {
        return $this->user_id;
    }
    public function getImgName()
    {
        return $this->image_name;
    }
    public function getTitle()
    {
        return $this->title;
    }
    public function getContent()
    {
        return $this->content;
    }
    public function getExcerpt()
    {
        return $this->excerpt;
    }
    public function getAuthorId()
    {
        return $this->author_id;
    }
    public function getCreatedAt()
    {
        return $this->created_at;
    }

}