<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\PostModel;
use Blog\Models\UserModel;
use Blog\Models\CategoryModel;

class News extends Controller
{
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $postModel = new PostModel();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAllCategories();
        $action = $_GET['action'] ?? null;
        $post_id = $_GET['post_id'] ?? null;
        if ($action === 'delete' && $post_id) {

            $postModel->deleteById((int) $post_id, 'posts');
            header("Location: " . "news");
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
        $isAdmin = isset($_SESSION["status"]) && $_SESSION["status"] === "admin";
        $trending = $postModel->getTrendingPosts();
        $this->view('dashboard/news', ['user' => $user, 'postModel' => $postModel, 'isAdmin' => $isAdmin, 'categories' => $categories, 'trending' => $trending]);
    }




}