<?php
namespace Blog\Core;


class App
{
    private $controller = "Blog\\Controllers\\Home";
    private $method = "index";

    private function splitURL()
    {
        $URL = $_GET["url"] ?? "home";
        return explode("/", $URL);
    }

    public function loadController()
    {
        $URL = $this->splitURL();
        $class = "Blog\\Controllers\\" . ucfirst($URL[0]);
        $this->controller = class_exists($class) ? $class : "Blog\\Controllers\\_404";

        if (isset($URL[1]) && !empty($URL[1])) {
            $this->method = $URL[1];
        }

        $controller = new $this->controller;
        call_user_func([$controller, $this->method]);
    }

}