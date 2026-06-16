<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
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

            $userModel = new UserModel();
            $user = $userModel->findByEmail(trim($_POST['user'] ?? ''));

            if ($user && password_verify($_POST['password'], $user->getPass())) {

                $_SESSION['id'] = $user->getId();
                $_SESSION['status'] = $user->getStatus();
                $redirect = $user->getStatus() == "admin" ? "overview" : "news";
                header('Location: ' . ROOT . $redirect);
                exit;
            }
            $error = "Invalid email or password";
        } else {
            $error = null;
        }
        $toast = $_GET['msg'] ?? null;
        $this->view('Auth/Login', ['error' => $error, 'toast' => $toast]);
    }



}