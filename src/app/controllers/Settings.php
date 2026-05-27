<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\UserModel;
use Blog\Models\CategoryModel;

class Settings extends Controller
{
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo((int) $_SESSION['id']);
        $isAdmin = isset($_SESSION['status']) && $_SESSION['status'] === 'admin';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'create_category' && $isAdmin) {
                $name = trim($_POST['category_name'] ?? '');
                if ($name) {
                    (new CategoryModel())->createCategory($name);
                }
                header("Location: " . ROOT . "settings?msg=category_created");
                exit;
            }

            if ($action === 'create_admin' && $isAdmin) {
                $name  = trim($_POST['name'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $pass  = $_POST['password'] ?? '';
                if ($name && $email && $pass) {
                    $userModel->createAdmin($name, $email, $pass);
                }
                header("Location: " . ROOT . "settings?msg=admin_created");
                exit;
            }

            if ($action === 'update_profile') {
                $name   = trim($_POST['name'] ?? '');
                $bio    = trim($_POST['bio'] ?? '');
                $skills = trim($_POST['skills'] ?? '');
                $pass   = $_POST['pass'] ?? '';
                $userModel->updateInfo(
                    (int) $_SESSION['id'],
                    $name ?: $user->getName(),
                    $pass  ?: $user->getPass(),
                    $bio,
                    $skills
                );
                header("Location: " . ROOT . "settings?msg=profile_updated");
                exit;
            }
        }

        $this->view('dashboard/settings', [
            'user'    => $user,
            'isAdmin' => $isAdmin,
            'message' => $_GET['msg'] ?? null,
        ]);
    }
}
