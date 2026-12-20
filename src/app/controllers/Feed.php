<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\PostModel;

/** RSS feed of the newest posts. */
class Feed extends Controller
{
    public function index()
    {
        header('Content-Type: application/rss+xml; charset=UTF-8');
        $this->view('xml/feed', ['posts' => (new PostModel())->getFeedPage('', 0, 20, 0)]);
    }
}
