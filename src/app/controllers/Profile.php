<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Pager;
use Blog\Models\UserModel;
use Blog\Models\PostModel;
use Blog\Models\CategoryModel;

class Profile extends Controller
{
    public function index()
    {
        $this->authGuard();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_post') {
            $this->requirePostCsrf();
            $this->verifiedGuard();
            $post_id  = (int) ($_POST['post_id'] ?? 0);
            $title    = strip_tags(trim($_POST['title'] ?? ''));
            $body     = trim($_POST['body'] ?? '');
            $excerpt  = strip_tags(trim($_POST['excerpt'] ?? ''));
            $cat_id   = (int) ($_POST['category_id'] ?? 0);
            $publish  = ($_POST['visibility'] ?? '') === 'publish';
            if ($post_id && $title && $body && $cat_id) {
                $error = (new PostModel())->updatePost($post_id, (int) $_SESSION['id'], $title, $body, $excerpt, $cat_id, $publish);
            } else {
                $error = 'Title, category and content are required.';
            }
            if ($error) {
                $_SESSION['post_error'] = $error;
            }
            header('Location: ' . ROOT . 'profile' . ($error ? '' : ($publish ? '?msg=post_published' : '?msg=post_updated')));
            exit;
        }

        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $postModel = new PostModel();
        $pager = new Pager((int) ($_GET['page'] ?? 1), $postModel->countPostsByUser((int) $_SESSION['id']), 20);
        $myPosts = $postModel->getPostsByUser((int) $_SESSION['id'], $pager->perPage, $pager->offset);
        $categories = (new CategoryModel())->getAllCategories();
        $postError = $_SESSION['post_error'] ?? null;
        unset($_SESSION['post_error']);
        $this->view('dashboard/profile', [
            'postError'  => $postError,
            'user'       => $user,
            'myPosts'    => $myPosts,
            'pager'      => $pager,
            'categories' => $categories,
            'message'    => $_GET['msg'] ?? null,
        ]);
    }
}