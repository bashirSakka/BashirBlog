<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\PostModel;

class Sitemap extends Controller
{
    public function index()
    {
        header('Content-Type: application/xml; charset=UTF-8');
        $posts = (new PostModel())->getPublishedIndex(50000 - 2);
        $authors = array_unique(array_map(fn($post) => (int) $post->getUser_id(), $posts));
        $this->view('xml/sitemap', ['posts' => $posts, 'authors' => array_slice($authors, 0, 50000 - 2 - count($posts))]);
    }
}
