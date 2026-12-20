<?php
namespace Blog\Controllers;
use Blog\Core\Auth;
use Blog\Core\Controller;

class Logout extends Controller
{
    public function index()
    {
        Auth::forget();
        session_unset();
        session_destroy();
        header('Location: ' . ROOT . 'login');
        exit;
    }
}
