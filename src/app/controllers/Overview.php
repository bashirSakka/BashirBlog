<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

use Blog\Models\UserModel;
use Blog\Models\PostModel;
use Blog\Models\CategoryModel;

class Overview extends Controller
{
    public function index()
    {
        $this->authGuard();
        $postModel = new PostModel();
        $posts = $postModel->getPosts();
        $userModel = new UserModel();
        $this->makeSurePost();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAllCategories();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $users = $userModel->getUsers();
        $isAdmin = isset($_SESSION["status"]) && $_SESSION["status"] === "admin";
        $this->view('dashboard/overview', ['user' => $user, 'posts' => $posts, 'users' => $users, 'categories' => $categories, 'isAdmin' => $isAdmin]);
    }

    private function makeSurePost()
    {
        if (isset($_POST["post_blog"])) {
            if (empty($_POST['title']) || empty($_POST['category_id']) || empty($_POST['body'])) {
                die("All fields are required");
            } else {
                $title = strip_tags(trim($_POST["title"]));
                $body = trim($_POST["body"]);
                $excerpt = strip_tags(trim($_POST['excerpt'] ?? ''));
                $category_id = (int) $_POST["category_id"];
                $user_id = (int) $_SESSION["id"];
                $postModel = new PostModel();
                $postModel->createPost($title, $body, $excerpt, $category_id, $user_id);
                header("location:" . $_SERVER["REQUEST_URI"]);
                exit;
            }
        }
    }
}