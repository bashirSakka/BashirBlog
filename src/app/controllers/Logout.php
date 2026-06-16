<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

class Logout extends Controller
{
    public function index()
    {
        session_unset();
        session_destroy();
        header('Location: ' . ROOT . 'login');
        exit;
    }
}
