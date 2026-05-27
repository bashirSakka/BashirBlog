<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

class SignUp extends Controller
{
    public function index()
    {
        $this->view('Auth/SignUp');
    }
}