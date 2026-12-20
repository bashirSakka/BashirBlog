<?php
namespace Blog\Controllers;

class Robots
{
    public function index()
    {
        header('Content-Type: text/plain; charset=UTF-8');
        echo "User-agent: *\nDisallow:\n\nSitemap: " . ROOT . "sitemap.xml\n";
    }
}
