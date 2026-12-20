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
    public function removeImageFile(?string $imageName): void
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

    private const MAX_TITLE = 255;
    private const TITLE_TOO_LONG = "The title can have at most 255 characters.";

    /** Returns a user-facing error message, or null on success. */
    function createPost(string $title, string $body, string $excerpt, int $category_id, int $user_id, bool $draft = false): ?string
    {
        if (mb_strlen($title) > self::MAX_TITLE) {
            return self::TITLE_TOO_LONG;
        }
        [$fileName, $error] = $this->storeUploadedImage();
        if ($error) {
            return $error;
        }
        $fileName ??= "default.png";

        $sql = "INSERT INTO posts (title, content, excerpt, image_name, category_id, user_id, is_draft) VALUES (:title, :content, :excerpt, :image_name, :category_id, :user_id, :is_draft)";

        $this->get_row(
            $sql,
            [
                ':title' => $title,
                ':content' => $body,
                ':excerpt' => $excerpt,
                ':image_name' => $fileName,
                ':category_id' => $category_id,
                ':user_id' => $user_id,
                ':is_draft' => (int) $draft,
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

    /** One page of a post's comments, newest first. */
    function getComments(int $post_id, int $limit, int $offset)
    {

        $sql = "SELECT * FROM comments WHERE post_id = :post_id ORDER BY created_at DESC, id DESC LIMIT $limit OFFSET $offset";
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
     * A bad image does not block the text changes. $publish makes a draft public, dated now. Returns a user-facing error message, or null.
     */
    function updatePost(int $post_id, int $user_id, string $title, string $body, string $excerpt, int $category_id, bool $publish = false): ?string
    {
        if (mb_strlen($title) > self::MAX_TITLE) {
            return self::TITLE_TOO_LONG;
        }
        $post = $this->getPost($post_id);
        if (!$post || (int) $post->getUser_id() !== $user_id) {
            return "You can only edit your own posts.";
        }
        $oldImage = $post->getImgName();
        [$newImage, $error] = $this->storeUploadedImage();

        $this->get_row(
            "UPDATE posts SET title = :title, content = :content, excerpt = :excerpt, category_id = :category_id, image_name = :image_name"
                . ($publish && $post->is_draft ? ", is_draft = 0, created_at = NOW()" : "") . " WHERE id = :id AND user_id = :user_id",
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

    /** One page of published posts, optionally narrowed by a search, a category and/or an author. */
    function getFeedPage(string $search, int $category_id, int $limit, int $offset, int $author_id = 0): array
    {
        $viewer = (int) ($_SESSION['id'] ?? 0);
        [$where, $params] = $this->feedFilter($search, $category_id, $author_id);
        $result = $this->get_row(
            self::FEED_SQL . $where . self::NEWEST_FIRST . " LIMIT $limit OFFSET $offset",
            [':viewer_like' => $viewer, ':viewer_save' => $viewer] + $params
        );
        return $result ? $result : [];
    }

    function countFeed(string $search, int $category_id, int $author_id = 0): int
    {
        [$where, $params] = $this->feedFilter($search, $category_id, $author_id);
        return (int) $this->get_row("SELECT COUNT(*) AS num FROM posts p" . $where, $params)[0]->num;
    }

    private function feedFilter(string $search, int $category_id, int $author_id): array
    {
        $conditions = ["p.is_draft = 0"];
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
        if ($author_id) {
            $conditions[] = "p.user_id = :author";
            $params[':author'] = $author_id;
        }
        return [" WHERE " . implode(" AND ", $conditions), $params];
    }

    /** Id, author and date of every published post, newest first, for the sitemap. */
    function getPublishedIndex(int $limit): array
    {
        return $this->get_row("SELECT p.id, p.user_id, p.created_at FROM posts p WHERE p.is_draft = 0" . self::NEWEST_FIRST . " LIMIT $limit") ?: [];
    }

    function isPublished(int $post_id): bool
    {
        return (bool) $this->get_row("SELECT 1 AS found FROM posts WHERE id = :id AND is_draft = 0", [':id' => $post_id]);
    }

    /** $feedQuery is carried through each card's buttons so they return to the same feed page. */
    function genPosts(bool $admin, array $posts, array $feedQuery = []): void
    {
        foreach ($posts as $p) {
            $post_id = $p->getId();
            $actionUrl = fn(string $action) => 'news?' . htmlspecialchars(http_build_query(['action' => $action, 'post_id' => $post_id] + $feedQuery));
            $title = $p->getTitle();
            $post_content = $p->getExcerpt();
            $src = ROOT . "src/public/Posts/" . $p->getImgName();
            $createdAt = new DateTime($p->getCreatedAt());
            $createdAt = $createdAt->format("Y-m-d");
            $likes = (int) $p->like_count;
            $commentCount = (int) $p->comment_count;
            $liked = (bool) $p->viewer_liked;
            $saved = (bool) $p->viewer_saved;
            $category = $p->category_name ?? 'Uncategorized';
            $authorName = $p->author_name ?? 'Unknown';
            $isAuthorAdmin = ($p->author_status ?? null) === 'admin';
            $authorAvatar = \Blog\Core\AvatarHelper::fromRaw($p->author_avatar ?? null, $p->author_avatar_style ?? null);
            $authorId = (int) $p->getUser_id();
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
        $authorId = (int) $p->getUser_id();
        $isDraft = (bool) $p->is_draft;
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
    /** One page of saved posts, last saved first. */
    function getSavedPosts(int $user_id, int $limit, int $offset): array
    {
        $sql = "SELECT p.* FROM posts p
                INNER JOIN saved_posts sp ON p.id = sp.post_id
                WHERE sp.user_id = :user_id
                ORDER BY sp.created_at DESC, p.id DESC LIMIT $limit OFFSET $offset";
        $result = $this->get_row($sql, [':user_id' => $user_id]);
        return $result ? $result : [];
    }



    function countSavedPosts(int $user_id): int
    {
        return (int) $this->get_row("SELECT COUNT(*) AS num FROM saved_posts WHERE user_id = :id", [':id' => $user_id])[0]->num;
    }

    function countLikedPosts(int $user_id): int
    {
        return (int) $this->get_row("SELECT COUNT(*) AS num FROM likes WHERE user_id = :id", [':id' => $user_id])[0]->num;
    }

    function countCommentedPosts(int $user_id): int
    {
        return (int) $this->get_row("SELECT COUNT(DISTINCT post_id) AS num FROM comments WHERE user_id = :id", [':id' => $user_id])[0]->num;
    }

    /** One page of liked posts, last liked first. */
    function getLikedPosts(int $user_id, int $limit, int $offset): array
    {


        $sql = "SELECT p.id, p.title, p.excerpt, p.image_name, p.created_at
            FROM likes
            INNER JOIN posts p ON likes.post_id = p.id
            WHERE likes.user_id = :id
            ORDER BY likes.created_at DESC, likes.id DESC LIMIT $limit OFFSET $offset";


        $result = $this->get_row($sql, [':id' => $user_id]);
        return $result ? $result : [];
    }

    /** One page of posts the user commented on, newest post first. */
    function getUserCommentPosts(int $user_id, int $limit, int $offset): array
    {


        $sql = "SELECT DISTINCT
                p.id, p.title, p.excerpt, p.image_name, p.created_at
            FROM comments c
            INNER JOIN posts p ON c.post_id = p.id
            WHERE c.user_id = :id
            ORDER BY p.created_at DESC, p.id DESC LIMIT $limit OFFSET $offset";


        $result = $this->get_row($sql, [':id' => $user_id]);
        return $result ? $result : [];
    }



    function countPostsByUser(int $user_id): int
    {
        return (int) $this->get_row("SELECT COUNT(*) AS num FROM posts WHERE user_id = :id", [':id' => $user_id])[0]->num;
    }

    /** One page of the author's own posts, drafts first. */
    function getPostsByUser(int $user_id, int $limit, int $offset): array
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
                ORDER BY p.is_draft DESC, p.created_at DESC, p.id DESC LIMIT $limit OFFSET $offset";
        $result = $this->get_row($sql, [':user_id' => $user_id]);
        return $result ? $result : [];
    }

    /** Posts with the most likes, comments and saves in the last $days days. */
    function getTrendingPosts(int $days = 7, int $limit = 5): array
    {
        $recent = "created_at >= NOW() - INTERVAL " . $days . " DAY";
        $sql = "SELECT p.*,
                    cat.name AS category_name,
                    acc.name AS author_name,
                    acc.avatar AS author_avatar,
                    acc.avatar_style AS author_avatar_style,
                    (COUNT(DISTINCT l.user_id) + COUNT(DISTINCT c.id) + COUNT(DISTINCT sp.user_id)) AS trend_score
                FROM posts p
                LEFT JOIN likes l ON l.post_id = p.id AND l.$recent
                LEFT JOIN comments c ON c.post_id = p.id AND c.$recent
                LEFT JOIN saved_posts sp ON sp.post_id = p.id AND sp.$recent
                LEFT JOIN category cat ON p.category_id = cat.id
                LEFT JOIN accounts acc ON p.user_id = acc.id
                WHERE p.is_draft = 0
                GROUP BY p.id
                HAVING trend_score > 0
                ORDER BY trend_score DESC
                LIMIT " . (int) $limit;
        $result = $this->get_row($sql);
        return $result ? $result : [];
    }

    private $id;
    private $category_id;
    private $user_id;

    private $title;
    private $content;
    private $excerpt;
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
    public function getCreatedAt()
    {
        return $this->created_at;
    }

}