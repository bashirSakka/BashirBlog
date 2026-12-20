<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\UserModel;

class Help extends Controller
{
    public function index()
    {
        $this->authGuard();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $this->view('dashboard/help', ['user' => $user]);
    }
}
