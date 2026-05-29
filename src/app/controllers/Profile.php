<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\UserModel;
use Blog\Models\PostModel;

class Profile extends Controller
{
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);

        $postModel = new PostModel();
        $myPosts = $postModel->getPostsByUser((int) $_SESSION['id']);
        $this->view('dashboard/profile', ['user' => $user, 'myPosts' => $myPosts]);
    }
}