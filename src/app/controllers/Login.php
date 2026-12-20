<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\LoginThrottle;
use Blog\Models\UserModel;

class Login extends Controller
{
    public function index()
    {
        $this->authenticate();
    }
    private function authenticate()
    {
        $error = null;
        if (isset($_POST['login'])) {
            $email = is_string($_POST['user'] ?? null) ? trim($_POST['user']) : '';
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

            if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
                $this->view('Auth/Login', ['error' => 'Your session expired. Please try again.', 'toast' => null]);
                return;
            }
            if (LoginThrottle::isBlocked($email)) {
                http_response_code(429);
                $this->view('Auth/Login', ['error' => 'Too many failed attempts. Please try again in 15 minutes.', 'toast' => null]);
                return;
            }

            $userModel = new UserModel();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user->getPass())) {
                LoginThrottle::clear($email);
                // A fresh ID on sign-in stops session fixation; the old CSRF token goes with it.
                session_regenerate_id(true);
                unset($_SESSION['csrf_token']);
                $_SESSION['id'] = $user->getId();
                $_SESSION['status'] = $user->getStatus();
                $redirect = $user->getStatus() == "admin" ? "overview" : "news";
                header('Location: ' . ROOT . $redirect);
                exit;
            }
            LoginThrottle::recordFailure($email);
            $error = "Invalid email or password";
        } else {
            $error = null;
        }
        $toast = $_GET['msg'] ?? null;
        $this->view('Auth/Login', ['error' => $error, 'toast' => $toast]);
    }



}