<?php
namespace Blog\Core;

use Blog\Models\UserModel;

class Controller
{
    protected function authGuard(): void
    {
        if (!isset($_SESSION['id'])) {
            header('Location: ' . ROOT . 'login');
            exit;
        }
    }

    protected function isAdmin(): bool
    {
        return ($_SESSION['status'] ?? null) === 'admin';
    }

    protected function adminGuard(): void
    {
        $this->authGuard();
        if (!$this->isAdmin()) {
            header('Location: ' . ROOT . 'news');
            exit;
        }
    }

    /** Publishing and commenting wait until the address is confirmed, when the site asks for that. */
    protected function verifiedGuard(): void
    {
        $this->authGuard();
        $user = (new UserModel())->getAboutInfo((int) $_SESSION['id']);
        if ($user->needsVerification()) {
            header('Location: ' . ROOT . 'settings?msg=verify_needed');
            exit;
        }
    }

    protected function csrfToken(): string
    {
        return Csrf::token();
    }

    protected function verifyCsrf(?string $token): bool
    {
        return Csrf::verify($token);
    }

    protected function requirePostCsrf(): void
    {
        Csrf::requirePost();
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