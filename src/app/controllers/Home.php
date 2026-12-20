<?php
namespace Blog\Controllers;
use Blog\Core\Controller;

class Home extends Controller
{
    public function index()
    {
        $this->view("home");
    }

}