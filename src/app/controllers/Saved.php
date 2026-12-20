<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Pager;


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

        $pager = new Pager((int) ($_GET['page'] ?? 1), $postModel->countSavedPosts((int) $_SESSION['id']), 12);
        $posts = $postModel->getSavedPosts((int) $_SESSION['id'], $pager->perPage, $pager->offset);
        $this->view('dashboard/saved', ['user' => $user, 'postModel' => $postModel, 'posts' => $posts, 'pager' => $pager]);
    }
}