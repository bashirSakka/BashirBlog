<?php
namespace Blog\Controllers;
use Blog\Core\Auth;
use Blog\Core\Controller;
use Blog\Models\UserModel;

/** Where the links in confirmation emails lead. */
class VerifyEmail extends Controller
{
    public function index()
    {
        $newEmail = is_string($_GET['email'] ?? null) ? $_GET['email'] : null;
        $user = Auth::userFromVerify($_GET['id'] ?? null, $_GET['expires'] ?? null, $_GET['token'] ?? null, $newEmail);
        if (!$user) {
            http_response_code(400);
            $this->view('Auth/VerifyEmail');
            return;
        }
        $userModel = new UserModel();
        if ($newEmail === null) {
            $userModel->markVerified((int) $user->getId());
        } elseif (!$userModel->updateEmail((int) $user->getId(), $newEmail)) {
            http_response_code(400);
            $this->view('Auth/VerifyEmail', ['taken' => true]);
            return;
        }
        header('Location: ' . ROOT . (isset($_SESSION['id']) ? 'settings' : 'Login') . '?msg=email_verified');
        exit;
    }
}
