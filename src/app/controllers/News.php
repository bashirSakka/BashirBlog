<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Csrf;
use Blog\Models\PostModel;
use Blog\Models\UserModel;
use Blog\Models\CategoryModel;

class News extends Controller
{
    private function makePost(): void
    {
        if (isset($_POST['post_blog'])) {
            Csrf::requirePost();
            $title   = strip_tags(trim($_POST['title'] ?? ''));
            $body    = trim($_POST['body'] ?? '');
            $excerpt = strip_tags(trim($_POST['excerpt'] ?? ''));
            $cat_id  = (int) ($_POST['category_id'] ?? 0);
            if ($title && $body && $cat_id) {
                $error = (new PostModel())->createPost($title, $body, $excerpt, $cat_id, (int) $_SESSION['id']);
                if ($error) {
                    $_SESSION['post_error'] = $error;
                }
            }
            header('Location: ' . ROOT . 'news');
            exit;
        }
    }

    public function index()
    {
        $this->authGuard();
        $this->makePost();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $postModel = new PostModel();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAllCategories();
        $action = $_GET['action'] ?? null;
        $post_id = $_GET['post_id'] ?? null;
        $isAdmin = isset($_SESSION["status"]) && $_SESSION["status"] === "admin";
        if (in_array($action, ['delete', 'like', 'save'], true) && $post_id) {
            Csrf::requirePost();
        }
        if ($action === 'delete' && $post_id) {
            $post = $postModel->getPost((int) $post_id);
            $isOwner = $post && (int) $post->getUser_id() === (int) $_SESSION['id'];
            if ($post && ($isAdmin || $isOwner)) {
                $postModel->deletePost((int) $post_id);
            }
            header("Location: " . ROOT . "news");
            exit;
        }
        if ($action === 'like' && $post_id) {
            $postModel->toggleLike((int) $_SESSION['id'], (int) $post_id);
            header("Location: " . ROOT . "news");
            exit;
        }
        if ($action === 'save' && $post_id) {
            $postModel->toggleSave((int) $post_id, (int) $_SESSION['id']);
            header("Location: " . ROOT . "news");
            exit;
        }
        $postError = $_SESSION['post_error'] ?? null;
        unset($_SESSION['post_error']);
        $trending = $postModel->getTrendingPosts();
        $searchQuery = trim($_GET['q'] ?? '');
        $posts = $searchQuery ? $postModel->searchPosts($searchQuery) : $postModel->getPosts();
        $this->view('dashboard/news', ['user' => $user, 'postModel' => $postModel, 'posts' => $posts, 'searchQuery' => $searchQuery, 'isAdmin' => $isAdmin, 'categories' => $categories, 'trending' => $trending, 'postError' => $postError]);
    }




}