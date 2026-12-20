<?php
namespace Blog\Controllers;
use Blog\Core\Auth;
use Blog\Core\Controller;
use Blog\Core\LoginThrottle;
use Blog\Models\UserModel;

class ForgotPassword extends Controller
{
    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->view('Auth/ForgotPassword');
            return;
        }
        if (!$this->verifyCsrf($_POST['csrf_token'] ?? null)) {
            $this->view('Auth/ForgotPassword', ['error' => 'Your session expired. Please try again.']);
            return;
        }
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('Auth/ForgotPassword', ['error' => 'Please enter a valid email address.']);
            return;
        }
        // Counted separately from sign-in attempts for the same address.
        $throttleKey = 'reset:' . $email;
        if (LoginThrottle::isBlocked($throttleKey)) {
            http_response_code(429);
            $this->view('Auth/ForgotPassword', ['error' => 'Too many requests. Please try again in 15 minutes.']);
            return;
        }
        LoginThrottle::recordFailure($throttleKey);

        $userModel = new UserModel();
        $match = $userModel->findByEmail($email);
        if ($match) {
            $this->sendLink($userModel->getAboutInfo($match->getId()));
        }
        // Same answer either way, so this page can't be used to find out who has an account.
        $this->view('Auth/ForgotPassword', ['sent' => true]);
    }

    private function sendLink(UserModel $user): void
    {
        $body = "Hello " . $user->getName() . ",\r\n\r\n"
            . "Someone asked to reset your password on The.Blog. To choose a new one, open this link within one hour:\r\n\r\n"
            . Auth::resetLink($user) . "\r\n\r\n"
            . "If this wasn't you, ignore this email. Your password stays the same.\r\n";
        $headers = [
            'From' => 'The.Blog <' . MAIL_FROM . '>',
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];
        // Always the stored address, never the one typed into the form.
        if (!@mail($user->getEmail(), 'Reset your password', $body, $headers)) {
            error_log('ForgotPassword: the server could not send the reset email.');
        }
    }
}
