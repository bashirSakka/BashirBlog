<?php
namespace Blog\Controllers;
use Blog\Core\Auth;
use Blog\Core\Controller;
use Blog\Core\LoginThrottle;
use Blog\Models\UserModel;

class ResetPassword extends Controller
{
    public function index()
    {
        $isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
        $source = $isPost ? $_POST : $_GET;
        $link = [
            'id' => $source['id'] ?? null,
            'expires' => $source['expires'] ?? null,
            'token' => $source['token'] ?? null,
        ];
        $user = Auth::userFromReset($link['id'], $link['expires'], $link['token']);
        if (!$user) {
            http_response_code(400);
            $this->view('Auth/ResetPassword', ['link' => null]);
            return;
        }

        $error = null;
        if ($isPost) {
            $pass = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
                $error = 'Your session expired. Please try again.';
            } elseif (strlen($pass) < UserModel::MIN_PASSWORD) {
                $error = 'Password must be at least ' . UserModel::MIN_PASSWORD . ' characters.';
            } elseif ($pass !== ($_POST['password_confirm'] ?? null)) {
                $error = 'The two passwords do not match.';
            } else {
                (new UserModel())->updatePassword((int) $user->getId(), $pass);
                LoginThrottle::clear($user->getEmail());
                header('Location: ' . ROOT . 'Login?msg=password_reset');
                exit;
            }
        }
        $this->view('Auth/ResetPassword', ['link' => $link, 'error' => $error]);
    }
}
