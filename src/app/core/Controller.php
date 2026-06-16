<?php
namespace Blog\Core;
class Controller
{
    protected function authGuard(): void
    {
        if (!isset($_SESSION['id'])) {
            header('Location: ' . ROOT . 'login');
            exit;
        }
    }

    protected function view($name, $data = [])
    {
        extract($data);
        $filename = __DIR__ . "/../views/" . $name . ".view.php";
        if (file_exists($filename)) {
            require $filename;
        } else {

            require __DIR__ . "/../views/404.view.php";
        }
    }
}