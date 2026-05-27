<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

use Blog\Models\UserModel;
use Blog\Models\PostModel;
use Blog\Models\CategoryModel;

class OverView extends Controller
{
    public function index()
    {
        $postModel = new PostModel();
        $posts = $postModel->getPosts();
        $user = new UserModel();
        $this->makeSurePost();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAllCategories();
        $user = $user->getAboutInfo($_SESSION["id"]);
        $users = $user->getUsers();
        $this->view('dashboard/overView', ['user' => $user, 'posts' => $posts, 'users' => $users, 'categories' => $categories]);
    }

    function makeSurePost()
    {
        if (isset($_POST["post_blog"])) {
            if (empty($_POST['title']) || empty($_POST['category_id']) || empty($_POST['body']) || !isset($_FILES['img'])) {
                die("All fields are required");
            } else {
                $title = $_POST["title"];
                $body = $_POST["body"];
                $category_id = $_POST["category_id"];
                $user_id = $_SESSION["id"];
                $postModel = new PostModel();
                $postModel->createPost($title, $body, $category_id, $user_id);
                header("location:" . $_SERVER["REQUEST_URI"]);
                exit;
            }
        }
    }
}