<?php

namespace Blog\Controllers;
use Blog\Core\Controller;
class _404 extends Controller
{
    public function index()
    {
        $this->view("404");
    }
}