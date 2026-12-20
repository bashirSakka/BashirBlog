<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Csrf;
use Blog\Core\Pager;
use Blog\Models\PostModel;
use Blog\Models\UserModel;
use Blog\Models\CategoryModel;

class News extends Controller
{
    private function makePost(): void
    {
        if (isset($_POST['post_blog'])) {
            Csrf::requirePost();
            $this->verifiedGuard();
            $draft   = $_POST['post_blog'] === 'draft';
            $title   = strip_tags(trim($_POST['title'] ?? ''));
            $body    = trim($_POST['body'] ?? '');
            $excerpt = strip_tags(trim($_POST['excerpt'] ?? ''));
            $cat_id  = (int) ($_POST['category_id'] ?? 0);
            $error = $title && $body && $cat_id
                ? (new PostModel())->createPost($title, $body, $excerpt, $cat_id, (int) $_SESSION['id'], $draft)
                : 'Title, category and content are required.';
            if ($error) {
                $_SESSION['post_error'] = $error;
            }
            header('Location: ' . ROOT . ($draft && !$error ? 'profile?msg=draft_saved' : 'news'));
            exit;
        }
    }

    /** Back to the feed or author page the visitor was on. */
    private function backToFeed(array $feedQuery): void
    {
        $author = (int) ($_GET['author'] ?? 0);
        if ($author) {
            $query = ['id' => $author] + array_intersect_key($feedQuery, ['page' => 1]);
            header("Location: " . ROOT . "Author?" . http_build_query($query));
            exit;
        }
        header("Location: " . ROOT . "news" . ($feedQuery ? '?' . http_build_query($feedQuery) : ''));
        exit;
    }

    public function index()
    {
        $action = $_GET['action'] ?? null;
        $isWrite = isset($_POST['post_blog']) || in_array($action, ['delete', 'like', 'save'], true);
        // Anyone can read the feed; changing anything needs an account.
        if ($isWrite) {
            $this->authGuard();
        }
        $this->makePost();
        $userId = (int) ($_SESSION['id'] ?? 0);
        $user = $userId ? (new UserModel())->getAboutInfo($userId) : null;
        $postModel = new PostModel();
        $categoryModel = new CategoryModel();
        $categories = $categoryModel->getAllCategories();
        $post_id = $_GET['post_id'] ?? null;
        $isAdmin = isset($_SESSION["status"]) && $_SESSION["status"] === "admin";

        $searchQuery = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
        $categoryId = (int) ($_GET['category'] ?? 0);
        $page = (int) ($_GET['page'] ?? 1);
        $filters = array_filter(['q' => $searchQuery, 'category' => $categoryId]);
        $feedQuery = $filters + ($page > 1 ? ['page' => $page] : []);

        if ($isWrite && $post_id) {
            Csrf::requirePost();
        }
        if ($action === 'delete' && $post_id) {
            $post = $postModel->getPost((int) $post_id);
            $isOwner = $post && (int) $post->getUser_id() === $userId;
            if ($post && ($isAdmin || $isOwner)) {
                $postModel->deletePost((int) $post_id);
            }
            $this->backToFeed($feedQuery);
        }
        // Drafts and posts deleted in the meantime can't be liked or saved.
        $isPublished = $isWrite && $post_id && $postModel->isPublished((int) $post_id);
        if ($action === 'like' && $post_id) {
            $isPublished && $postModel->toggleLike($userId, (int) $post_id);
            $this->backToFeed($feedQuery);
        }
        if ($action === 'save' && $post_id) {
            $isPublished && $postModel->toggleSave((int) $post_id, $userId);
            $this->backToFeed($feedQuery);
        }
        $postError = $_SESSION['post_error'] ?? null;
        unset($_SESSION['post_error']);
        $trending = $postModel->getTrendingPosts();
        $pager = new Pager($page, $postModel->countFeed($searchQuery, $categoryId));
        $posts = $postModel->getFeedPage($searchQuery, $categoryId, $pager->perPage, $pager->offset);
        $this->view('dashboard/news', ['user' => $user, 'postModel' => $postModel, 'posts' => $posts, 'pager' => $pager, 'filters' => $filters, 'feedQuery' => $feedQuery, 'categoryId' => $categoryId, 'searchQuery' => $searchQuery, 'isAdmin' => $isAdmin, 'categories' => $categories, 'trending' => $trending, 'postError' => $postError, 'meta' => [
            'title' => 'News',
            'description' => 'The latest stories and opinions on The.Blog.',
            'url' => ROOT . 'news' . ($feedQuery ? '?' . http_build_query($feedQuery) : ''),
            // Search results are endless variations of the same list.
            'noindex' => $searchQuery !== '',
        ]]);
    }




}