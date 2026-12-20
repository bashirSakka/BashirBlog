<?php
namespace Blog\Controllers;
use Blog\Core\AvatarHelper;
use Blog\Core\Controller;
use Blog\Core\Pager;
use Blog\Models\PostModel;
use Blog\Models\UserModel;

/** A writer's public page: who they are and what they have published. */
class Author extends Controller
{
    public function index()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $userModel = new UserModel();
        $author = $id ? $userModel->getAboutInfo($id) : false;
        if (!$author) {
            http_response_code(404);
            $this->view('404');
            return;
        }
        $postModel = new PostModel();
        $pager = new Pager((int) ($_GET['page'] ?? 1), $postModel->countFeed('', 0, $id));
        $this->view('dashboard/author', [
            'user' => isset($_SESSION['id']) ? $userModel->getAboutInfo((int) $_SESSION['id']) : null,
            'author' => $author,
            'postModel' => $postModel,
            'posts' => $postModel->getFeedPage('', 0, $pager->perPage, $pager->offset, $id),
            'pager' => $pager,
            'isAdmin' => $this->isAdmin(),
            'meta' => [
                'title' => $author->getName(),
                'description' => $author->getBio() ?: 'Posts by ' . $author->getName() . ' on The.Blog.',
                'url' => ROOT . 'Author?id=' . $id . ($pager->page > 1 ? '&page=' . $pager->page : ''),
                'image' => $author->getAvatar() ? AvatarHelper::src($author) : null,
                'type' => 'profile',
            ],
        ]);
    }
}
