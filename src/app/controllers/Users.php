<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Pager;
use Blog\Models\UserModel;

/** Admin page: everyone with an account. */
class Users extends Controller
{
    /** action => [status the account must have, status it gets, message shown afterwards] */
    private const CHANGES = [
        'promote' => ['user', 'admin', 'promoted'],
        'demote' => ['admin', 'user', 'demoted'],
        'ban' => ['user', 'banned', 'banned'],
        'unban' => ['banned', 'user', 'unbanned'],
    ];

    public function index()
    {
        $this->adminGuard();
        $userModel = new UserModel();
        $source = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;
        $search = is_string($source['q'] ?? null) ? trim($source['q']) : '';
        $page = (int) ($source['page'] ?? 1);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->requirePostCsrf();
            $message = $this->change($userModel, (int) ($_POST['user_id'] ?? 0), (string) ($_POST['action'] ?? ''));
            header('Location: ' . ROOT . 'users?' . http_build_query(array_filter(['q' => $search]) + ($page > 1 ? ['page' => $page] : []) + ['msg' => $message]));
            exit;
        }

        $pager = new Pager($page, $userModel->countUsers($search), 20);
        $this->view('dashboard/users', [
            'user' => $userModel->getAboutInfo((int) $_SESSION['id']),
            'users' => $userModel->getUsersPage($search, $pager->perPage, $pager->offset),
            'pager' => $pager,
            'search' => $search,
            'message' => $_GET['msg'] ?? null,
        ]);
    }

    private function change(UserModel $userModel, int $id, string $action): string
    {
        // Nobody can act on themselves here, so at least one admin always remains.
        if ($id === (int) $_SESSION['id']) {
            return 'self';
        }
        if ($action === 'delete') {
            $target = $userModel->getAboutInfo($id);
            if (!$target || $target->getStatus() === 'admin') {
                return 'failed';
            }
            $userModel->deleteAccount($id);
            return 'deleted';
        }
        if (!isset(self::CHANGES[$action])) {
            return 'failed';
        }
        [$from, $to, $message] = self::CHANGES[$action];
        return $userModel->changeStatus($id, $from, $to) ? $message : 'failed';
    }
}
