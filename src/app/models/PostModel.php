<?php
namespace Blog\Models;
use Blog\Core\Model;
use DateTime;
class PostModel extends Model
{
    function createPost(string $title, string $body, string $excerpt, int $category_id, int $user_id): void
    {

        $targetDir = FILELOAD . "/Posts/";
        $max_size = 2 * 1024 * 1024; // 2 MB



        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        if (!empty($_FILES["img"]["name"])) {
            if ($_FILES["img"]["size"] > $max_size) {
                die("File is too large");
            }
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($_FILES["img"]["type"], $allowedTypes)) {
                die("Invalid file type");
            }
            $ext = pathinfo($_FILES["img"]["name"], PATHINFO_EXTENSION);
            $fileName = uniqid('post_', true) . '.' . $ext;
            move_uploaded_file($_FILES["img"]["tmp_name"], $targetDir . $fileName);
        } else {
            $fileName = "default.png";
        }

        $sql = "INSERT INTO posts (title, content, excerpt, image_name, category_id, user_id) VALUES (:title, :content, :excerpt, :image_name, :category_id, :user_id)";

        $result = $this->get_row(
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
        if ($row && $row[0]->image_name) {
            $filePath = __DIR__ . "/../../public/Posts/" . $row[0]->image_name;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $this->get_row("DELETE FROM posts WHERE id = :id", [':id' => $post_id]);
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
    function genComments(int $post_id, $author, $user_id)
    {
        $comment = array();
        $current_user = '';
        $comments = getComments($post_id);
        $user = getAboutInfo($user_id);

        foreach ($comments as $c) {
            if ($c->getAuthor() == $author) {
                $current_user = '
               <div class="form-group  border-radius-6">


            <fieldset>

                <legend>' . $user->getName() . '</legend>
                <div class="comments">' . $c->getBody() . '</div>
                
                </fieldset>
                <h4 class="created_at_comment">created at:' . $c->getCreatedAt() . ' </h4>
                <div class="space"></div>
                 <a href="deleteComment.php?id=' . $c->getId() . '"><button name="delete" class="submit_btn">Delete</button></a>
               <a href="edit.php?id=' . $c->getId() . '&post_id=' . $c->getPostId() . '">  <button name="edit" class="submit_btn">Edit</button></a>
        </div>
        <div class="space"></div>
        <div class="space"></div>
        ';
                array_push($comment, $current_user);
            }
        }
        foreach ($comments as $c) {

            if ($c->getAuthor() == $author) {
                continue;
            }
            $cmt = '
               <div class="form-group border-radius-6">


            <fieldset>

                <legend>' . $c->getAuthor() . '</legend>
                <div class="comments">' . $c->getBody() . '</div>
                </fieldset>
                <h4 class="created_at_comment">created at:' . $c->getCreatedAt() . ' </h4>


        </div>
        <div class="space"></div>
        <div class="space"></div>
        ';

            array_push($comment, $cmt);
        }
        return $comment;
    }


    function updatePost(int $post_id, int $user_id, string $title, string $body, string $excerpt, int $category_id): void
    {
        $this->get_row(
            "UPDATE posts SET title = :title, content = :content, excerpt = :excerpt, category_id = :category_id WHERE id = :id AND user_id = :user_id",
            [':title' => $title, ':content' => $body, ':excerpt' => $excerpt, ':category_id' => $category_id, ':id' => $post_id, ':user_id' => $user_id]
        );
    }

    function getPosts(): array
    {
        $result = $this->get_row("SELECT * FROM posts");
        return $result ? $result : [];
    }

    function searchPosts(string $query): array
    {
        $q = '%' . $query . '%';
        $result = $this->get_row(
            "SELECT * FROM posts WHERE title LIKE :q OR excerpt LIKE :q",
            [':q' => $q]
        );
        return $result ? $result : [];
    }



    function genPosts(bool $admin = false, ?array $posts = null): void
    {
        if ($posts === null) {
            $posts = $this->getPosts();
        }

        foreach ($posts as $p) {
            $post_id = $p->getId();
            $title = $p->getTitle();
            $post_content = $p->getExcerpt();
            $src = ROOT . "src/public/Posts/" . $p->getImgName();
            $createdAt = new DateTime($p->getCreatedAt());
            $createdAt = $createdAt->format("Y-m-d");
            $likes = $this->getLikesCount($post_id);
            $category = $this->findById($p->getCategory_id(), 'category')[0]->name;
            $commentCount = $this->getCommentsCount($post_id);
            $liked = $this->hasLiked($post_id, (int) $_SESSION['id']);
            $saved = $this->hasSaved($post_id, (int) $_SESSION['id']);
            $authorRow = $this->findById($p->getUser_id(), 'accounts')[0];
            $authorName = $authorRow->name ?? 'Unknown';
            $isAuthorAdmin = isset($authorRow->status) && $authorRow->status === 'admin';
            $authorAvatar = \Blog\Core\AvatarHelper::fromRaw($authorRow->avatar ?? null, $authorRow->avatar_style ?? null);
            $delete = $admin
                ? "<a href=\"news?action=delete&post_id={$post_id}\" class=\"pc-delete-btn text-decoration-none text-dark\">
                   <i class=\"ti ti-trash\" aria-hidden=\"true\"></i>  
                   Delete</a>"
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
        $post_id = $p->getId();
        $title = $p->getTitle();
        $content = $p->getContent();
        $src = ROOT . "src/public/Posts/" . $p->getImgName();
        $likes = $this->getLikesCount($p->getId());
        $commentCount = $this->getCommentsCount($p->getId());
        $authorRow = $this->findById($p->getUser_id(), 'accounts')[0];
        $authorName = $authorRow->name ?? 'Unknown';
        $authorAvatar = \Blog\Core\AvatarHelper::fromRaw($authorRow->avatar ?? null, $authorRow->avatar_style ?? null);
        $liked = $this->hasLiked($p->getId(), (int) $_SESSION['id']);
        $category = $this->findById($p->getCategory_id(), 'category')[0]->name;
        $date = (new \DateTime($p->getCreatedAt()))->format("M j, Y");
        $wordCount = str_word_count(strip_tags($content));
        $readTime = max(1, (int) ceil($wordCount / 200));

        include FILELOAD . "components/single_card.php";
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
                LEFT JOIN likes l ON l.post_id = p.id AND l.created_at >= NOW() - INTERVAL " . (int) $days . " DAY
                LEFT JOIN comments c ON c.post_id = p.id AND c.created_at >= NOW() - INTERVAL " . (int) $days . " DAY
                LEFT JOIN saved_posts sp ON sp.post_id = p.id AND sp.created_at >= NOW() - INTERVAL " . (int) $days . " DAY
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