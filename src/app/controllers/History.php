<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Pager;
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
        $id = (int) $_SESSION['id'];
        $likedCount = $postModel->countLikedPosts($id);
        $commentedCount = $postModel->countCommentedPosts($id);
        $tab = ($_GET['tab'] ?? '') === 'commented' ? 'commented' : 'liked';
        $pager = new Pager((int) ($_GET['page'] ?? 1), $tab === 'liked' ? $likedCount : $commentedCount, 12);
        $posts = $tab === 'liked'
            ? $postModel->getLikedPosts($id, $pager->perPage, $pager->offset)
            : $postModel->getUserCommentPosts($id, $pager->perPage, $pager->offset);
        $this->view("dashboard/history", [
            'user' => $user,
            'postModel' => $postModel,
            'tab' => $tab,
            'posts' => $posts,
            'pager' => $pager,
            'likedCount' => $likedCount,
            'commentedCount' => $commentedCount,
        ]);
    }

}