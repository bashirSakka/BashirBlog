<?php
namespace Blog\Controllers;
use Blog\Core\Auth;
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
            $this->requirePostCsrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'create_category' && $isAdmin) {
                $name = $this->categoryName();
                if ($name === null) {
                    $msg = 'category_invalid';
                } else {
                    $msg = (new CategoryModel())->createCategory($name) ? 'category_created' : 'category_exists';
                }
                header("Location: " . ROOT . "settings?msg=" . $msg);
                exit;
            }

            if ($action === 'update_category' && $isAdmin) {
                $name = $this->categoryName();
                if ($name === null) {
                    $msg = 'category_invalid';
                } else {
                    $msg = (new CategoryModel())->updateCategory((int) ($_POST['category_id'] ?? 0), $name) ? 'category_updated' : 'category_exists';
                }
                header("Location: " . ROOT . "settings?msg=" . $msg);
                exit;
            }

            if ($action === 'delete_category' && $isAdmin) {
                $deleted = (new CategoryModel())->deleteCategory((int) ($_POST['category_id'] ?? 0), (int) ($_POST['move_to'] ?? 0));
                header("Location: " . ROOT . "settings?msg=" . ($deleted ? 'category_deleted' : 'category_in_use'));
                exit;
            }

            if ($action === 'create_admin' && $isAdmin) {
                $name = strip_tags(trim($_POST['name'] ?? ''));
                $email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
                $pass = $_POST['password'] ?? '';
                if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < UserModel::MIN_PASSWORD || UserModel::tooLong(['name' => $name, 'email' => $email])) {
                    $msg = 'admin_invalid';
                } elseif ($userModel->findByEmail($email) || !$userModel->createAccount($name, $email, $pass, 'admin')) {
                    $msg = 'admin_exists';
                } else {
                    $msg = 'admin_created';
                }
                header("Location: " . ROOT . "settings?msg=" . $msg);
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
                $msg = 'avatar_updated';
                if (!empty($_FILES['avatar']['name'])) {
                    $file = $_FILES['avatar'];
                    $extensions = [
                        'image/jpeg' => 'jpg',
                        'image/png' => 'png',
                        'image/gif' => 'gif',
                        'image/webp' => 'webp',
                    ];
                    $maxSize = 2 * 1024 * 1024;
                    // Detect the real type from file contents; never trust the client-sent MIME or extension.
                    $mime = $file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])
                        ? (new \finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name'])
                        : null;
                    if (
                        $mime === null || !isset($extensions[$mime]) || $file['size'] > $maxSize
                        || @getimagesize($file['tmp_name']) === false
                    ) {
                        $msg = 'avatar_invalid';
                    } else {
                        $dir = FILELOAD . 'avatars/';
                        if (!is_dir($dir)) {
                            mkdir($dir, 0755, true);
                        }
                        $fileName = 'avatar_' . (int) $_SESSION['id'] . '.' . $extensions[$mime];
                        if (move_uploaded_file($file['tmp_name'], $dir . $fileName)) {
                            // Remove a previous avatar saved under a different extension.
                            foreach (glob($dir . 'avatar_' . (int) $_SESSION['id'] . '.*') as $old) {
                                if (basename($old) !== $fileName) {
                                    @unlink($old);
                                }
                            }
                            $userModel->updateAvatar((int) $_SESSION['id'], $fileName);
                        } else {
                            $msg = 'avatar_invalid';
                        }
                    }
                }
                header("Location: " . ROOT . "settings?msg=" . $msg);
                exit;
            }

            if ($action === 'update_profile') {
                $name = strip_tags(trim($_POST['name'] ?? ''));
                $bio = strip_tags(trim($_POST['bio'] ?? ''));
                $profession = strip_tags(trim($_POST['profession'] ?? ''));
                $newPass = $_POST['pass'] ?? '';
                if ($newPass !== '') {
                    $passError = null;
                    if (!password_verify($_POST['current_pass'] ?? '', $user->getPass())) {
                        $passError = 'password_wrong';
                    } elseif (strlen($newPass) < UserModel::MIN_PASSWORD) {
                        $passError = 'password_short';
                    }
                    if ($passError) {
                        header("Location: " . ROOT . "settings?msg=" . $passError);
                        exit;
                    }
                }
                if (UserModel::tooLong(['name' => $name, 'profession' => $profession, 'bio' => $bio])) {
                    header("Location: " . ROOT . "settings?msg=profile_too_long");
                    exit;
                }
                $pass = $newPass !== '' ? password_hash($newPass, PASSWORD_DEFAULT) : $user->getPass();
                $saved = $userModel->updateInfo(
                    (int) $_SESSION['id'],
                    $name ?: $user->getName(),
                    $pass,
                    $bio,
                    $profession
                );
                if (!$saved) {
                    header("Location: " . ROOT . "settings?msg=name_taken");
                    exit;
                }
                if ($newPass !== '') {
                    Auth::refreshRemembered((int) $_SESSION['id']);
                }
                header("Location: " . ROOT . "settings?msg=profile_updated");
                exit;
            }
        }

        $this->view('dashboard/settings', [
            'user' => $user,
            'isAdmin' => $isAdmin,
            'categories' => $isAdmin ? (new CategoryModel())->getCategoriesWithCounts() : [],
            'message' => $_GET['msg'] ?? null,
        ]);
    }

    /** The submitted category name, or null when it is empty or too long. */
    private function categoryName(): ?string
    {
        $name = strip_tags(trim($_POST['category_name'] ?? ''));
        return $name !== '' && mb_strlen($name) <= CategoryModel::MAX_NAME ? $name : null;
    }
}
