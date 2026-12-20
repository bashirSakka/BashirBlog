<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

use Blog\Models\UserModel;
use Blog\Models\PostModel;
use Blog\Models\StatsModel;
use Blog\Models\CategoryModel;

class Overview extends Controller
{
    public function index()
    {
        $this->adminGuard();
        $userModel = new UserModel();
        $this->makeSurePost();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAllCategories();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $stats = new StatsModel();
        $postError = $_SESSION['post_error'] ?? null;
        unset($_SESSION['post_error']);
        $this->view('dashboard/overview', [
            'user' => $user,
            'totals' => $stats->totals(),
            'activity' => $stats->activity(),
            'latestPosts' => $stats->latestPosts(),
            'categories' => $categories,
            'isAdmin' => true,
            'postError' => $postError,
        ]);
    }

    private function makeSurePost()
    {
        if (isset($_POST["post_blog"])) {
            $this->requirePostCsrf();
            $this->verifiedGuard();
            $draft = $_POST['post_blog'] === 'draft';
            $title = strip_tags(trim($_POST['title'] ?? ''));
            $body = trim($_POST['body'] ?? '');
            $excerpt = strip_tags(trim($_POST['excerpt'] ?? ''));
            $category_id = (int) ($_POST['category_id'] ?? 0);
            $error = $title && $body && $category_id
                ? (new PostModel())->createPost($title, $body, $excerpt, $category_id, (int) $_SESSION['id'], $draft)
                : 'Title, category and content are required.';
            if ($error) {
                $_SESSION['post_error'] = $error;
            }
            header('Location: ' . ROOT . ($error ? 'overview#uploadForm' : ($draft ? 'profile?msg=draft_saved' : 'overview')));
            exit;
        }
    }
}