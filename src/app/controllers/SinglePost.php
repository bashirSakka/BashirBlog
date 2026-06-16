<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\PostModel;
use Blog\Models\UserModel;

class SinglePost extends Controller
{
    public function index()
    {
        $this->authGuard();
        $postModel = new PostModel();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo((int) $_SESSION['id']);
        $post_id = (int) ($_GET['post_id'] ?? 0);
        $action = $_GET['action'] ?? null;

        if ($action === 'like' && $post_id) {
            $postModel->toggleLike((int) $_SESSION['id'], $post_id);
            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id");
            exit;
        }

        if ($action === 'comment' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $body = strip_tags(trim($_POST['body'] ?? ''));
            if ($body) {
                $postModel->addComment((int) $_SESSION['id'], $post_id, $user->getName(), $body);
            }
            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id#comments");
            exit;
        }
        if ($action === 'deleteComment') {
            $body = trim($_POST['body'] ?? '');
            $comment_id = (int) ($_GET['comment_id'] ?? 0);
            if ($comment_id) {
                $postModel->deleteById($comment_id, 'comments');
            }

            header("Location: " . ROOT . "SinglePost?action=read&post_id=$post_id#comments");
            exit;
        }

        $comments = $postModel->getComments($post_id);
        $this->view('post/singlePost', [
            'post' => $postModel,
            'post_id' => $post_id,
            'comments' => $comments,
            'current_user_id' => (int) $_SESSION['id'],
        ]);
    }
}