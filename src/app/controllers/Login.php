<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Core\Database;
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

            $user = new UserModel();
            $user = $user->findByEmail($_POST['user']);
            if ($user) {
                $_SESSION['id'] = $user->getId();
                $_SESSION['status'] = $user->getStatus();
                $redirect = $user->getStatus() == "admin" ? "Dashboard" : "userPage";
                header('Location: ' . ROOT . $redirect);
                exit;
            }

        } else {
            $error = "Invalid email or password";
        }
        $this->view('Auth/Login', ['error' => $error]);
    }



}