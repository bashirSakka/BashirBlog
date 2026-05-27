<?php
namespace Blog\Controllers;
use Blog\Core\Controller;
use Blog\Models\UserModel;

class Profile extends Controller
{
    public function index()
    {
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo($_SESSION["id"]);
        $skills = array_filter(array_map('trim', explode(',', $user->getSkills() ?? '')));
        $this->view('dashboard/profile', ['user' => $user, 'skills' => $skills]);
    }
}
