<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Pager;
use Blog\Core\PostFormatter;
use Blog\Models\PostModel;
use Blog\Models\UserModel;

class SinglePost extends Controller
{
    public function index()
    {
        $postModel = new PostModel();
        $post_id = (int) ($_GET['post_id'] ?? 0);
        $action = $_GET['action'] ?? null;
        // Anyone can read a post; changing anything needs an account.
        if ($_SERVER['REQUEST_METHOD'] === 'POST' || in_array($action, ['like', 'editComment', 'deleteComment'], true)) {
            $this->authGuard();
        }
        $userId = (int) ($_SESSION['id'] ?? 0);

        // A draft exists only for its author, and nobody can react to it.
        $post = $post_id ? $postModel->getPost($post_id) : null;
        if ($post && $post->is_draft && (int) $post->getUser_id() !== $userId) {
            $post = null;
        }
        $canReact = $post && !$post->is_draft;

        if ($action === 'like' && $post_id) {
            $this->requirePostCsrf();
            $canReact && $postModel->toggleLike((int) $_SESSION['id'], $post_id);
            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id");
            exit;
        }

        if ($action === 'comment' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostCsrf();
            $this->verifiedGuard();
            $body = strip_tags(trim($_POST['body'] ?? ''));
            if ($body && $canReact) {
                $user = (new UserModel())->getAboutInfo($userId);
                $postModel->addComment((int) $_SESSION['id'], $post_id, $user->getName(), $body);
            }
            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id#comments");
            exit;
        }
        if ($action === 'editComment') {
            $this->requirePostCsrf();
            $comment_id = (int) ($_POST['comment_id'] ?? 0);
            $body = strip_tags(trim($_POST['body'] ?? ''));
            if ($comment_id && $body) {
                $postModel->updateComment($comment_id, $userId, $body);
            }
            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id#comments");
            exit;
        }
        if ($action === 'deleteComment') {
            $this->requirePostCsrf();
            $comment_id = (int) ($_POST['comment_id'] ?? 0);
            if ($comment_id) {
                $rows = $postModel->findById($comment_id, 'comments');
                $comment = $rows ? $rows[0] : null;
                $isAdmin = ($_SESSION['status'] ?? null) === 'admin';
                if ($comment && ((int) $comment->user_id === (int) $_SESSION['id'] || $isAdmin)) {
                    $postModel->deleteById($comment_id, 'comments');
                    $post_id = (int) $comment->post_id;
                }
            }

            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id#comments");
            exit;
        }

        if (!$post) {
            http_response_code(404);
            $this->view('404');
            return;
        }

        $commentCount = (int) $postModel->getCommentsCount($post_id);
        $pager = new Pager((int) ($_GET['cpage'] ?? 1), $commentCount, 20);
        $comments = $postModel->getComments($post_id, $pager->perPage, $pager->offset);
        $text = html_entity_decode(strip_tags(PostFormatter::toHtml((string) $post->getContent())), ENT_QUOTES | ENT_HTML5);
        $summary = mb_strimwidth(trim((string) preg_replace('/\s+/', ' ', $text)), 0, 160, '…');
        $this->view('post/singlePost', [
            'post' => $postModel,
            'post_id' => $post_id,
            'comments' => $comments,
            'commentCount' => $commentCount,
            'pager' => $pager,
            'isDraft' => (bool) $post->is_draft,
            'current_user_id' => $userId,
            'is_admin' => ($_SESSION['status'] ?? null) === 'admin',
            'csrf_token' => $this->csrfToken(),
            'meta' => [
                'title' => $post->getTitle(),
                'description' => $post->getExcerpt() ?: $summary,
                'url' => ROOT . 'SinglePost?post_id=' . $post_id,
                'image' => ROOT . 'src/public/Posts/' . ($post->getImgName() ?? 'default.png'),
                'type' => 'article',
                'noindex' => (bool) $post->is_draft,
            ],
        ]);
    }
}