<?php
namespace Blog\Controllers;
use Blog\Core\Controller;


use Blog\Models\UserModel;
use Blog\Models\PostModel;
use Blog\Models\CategoryModel;

class Saved extends Controller
{
    public function index()
    {
        $this->authGuard();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $postModel = new PostModel();

        $posts = $postModel->getSavedPosts((int) $_SESSION['id']);
        $this->view('dashboard/saved', ['user' => $user, 'postModel' => $postModel, 'posts' => $posts]);
    }
}