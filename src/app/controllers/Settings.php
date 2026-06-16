<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\UserModel;
use Blog\Models\CategoryModel;

class Settings extends Controller
{
    public function index()
    {
        $this->authGuard();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo((int) $_SESSION['id']);
        $isAdmin = isset($_SESSION['status']) && $_SESSION['status'] === 'admin';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'create_category' && $isAdmin) {
                $name = strip_tags(trim($_POST['category_name'] ?? ''));
                if ($name) {
                    (new CategoryModel())->createCategory($name);
                }
                header("Location: " . ROOT . "settings?msg=category_created");
                exit;
            }

            if ($action === 'create_admin' && $isAdmin) {
                $name = strip_tags(trim($_POST['name'] ?? ''));
                $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                $pass = $_POST['password'] ?? '';
                if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 6) {
                    $userModel->createAccount($name, $email, $pass, 'admin');
                }
                header("Location: " . ROOT . "settings?msg=admin_created");
                exit;
            }

            if ($action === 'update_avatar_style') {
                $style = $_POST['avatar_style'] ?? '';
                if (in_array($style, \Blog\Core\AvatarHelper::VARIANTS, true)) {
                    $userModel->updateAvatarStyle((int) $_SESSION['id'], $style);
                }
                header("Location: " . ROOT . "settings?msg=avatar_updated");
                exit;
            }

            if ($action === 'update_avatar') {
                if (!empty($_FILES['avatar']['name'])) {
                    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
                    $maxSize = 2 * 1024 * 1024;
                    if (in_array($_FILES['avatar']['type'], $allowed) && $_FILES['avatar']['size'] <= $maxSize) {
                        $dir = FILELOAD . 'avatars/';
                        if (!is_dir($dir)) {
                            mkdir($dir, 0777, true);
                        }
                        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
                        $fileName = 'avatar_' . (int) $_SESSION['id'] . '.' . $ext;
                        move_uploaded_file($_FILES['avatar']['tmp_name'], $dir . $fileName);
                        $userModel->updateAvatar((int) $_SESSION['id'], $fileName);
                    }
                }
                header("Location: " . ROOT . "settings?msg=avatar_updated");
                exit;
            }

            if ($action === 'update_profile') {
                $name = strip_tags(trim($_POST['name'] ?? ''));
                $bio = strip_tags(trim($_POST['bio'] ?? ''));
                $profession = strip_tags(trim($_POST['profession'] ?? ''));
                $newPass = $_POST['pass'] ?? '';
                $pass = $newPass ? password_hash($newPass, PASSWORD_DEFAULT) : $user->getPass();
                $userModel->updateInfo(
                    (int) $_SESSION['id'],
                    $name ?: $user->getName(),
                    $pass,
                    $bio,
                    $profession
                );
                header("Location: " . ROOT . "settings?msg=profile_updated");
                exit;
            }
        }

        $this->view('dashboard/settings', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'message' => $_GET['msg'] ?? null,
        ]);
    }
}