<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\UserModel;
use Blog\Models\PostModel;

class History extends Controller
{
    public function index()
    {
        $this->authGuard();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $postModel = new PostModel();
        $likedPosts = $postModel->getLikedPosts((int) $_SESSION['id']);
        $commentedPosts = $postModel->getUserCommentPosts((int) $_SESSION['id']);
        $this->view("dashboard/history", [
            'user' => $user,
            'postModel' => $postModel,
            'likedPosts' => $likedPosts,
            'commentedPosts' => $commentedPosts,

        ]);
    }

}