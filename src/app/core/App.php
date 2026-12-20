<?php
namespace Blog\Core;


class App
{
    private $controller = "Blog\\Controllers\\Home";
    private $method = "index";

    /** Addresses that can't be class names. */
    private const ALIASES = ['sitemap.xml' => 'Sitemap', 'feed.xml' => 'Feed', 'robots.txt' => 'Robots'];

    private function splitURL()
    {
        $URL = $_GET["url"] ?? "home";
        return explode("/", $URL);
    }

    public function loadController()
    {
        $URL = $this->splitURL();
        $class = "Blog\\Controllers\\" . (self::ALIASES[$URL[0]] ?? ucfirst($URL[0]));
        $this->controller = class_exists($class) ? $class : "Blog\\Controllers\\_404";

        $controller = new $this->controller;

        if (isset($URL[1]) && $URL[1] !== '') {
            $this->method = $URL[1];
        }

        if (!$this->isRoutable($controller, $this->method)) {
            http_response_code(404);
            $controller = new \Blog\Controllers\_404;
            $this->method = "index";
        }

        call_user_func([$controller, $this->method]);
    }

    /**
     * Only whitelisted public methods are reachable by URL: "index" by default,
     * plus any a controller lists in a public $routable array.
     */
    private function isRoutable(object $controller, string $method): bool
    {
        $allowed = ['index'];
        if (property_exists($controller, 'routable') && is_array($controller->routable)) {
            $allowed = array_merge($allowed, $controller->routable);
        }

        return in_array($method, $allowed, true)
            && method_exists($controller, $method)
            && is_callable([$controller, $method]);
    }

}