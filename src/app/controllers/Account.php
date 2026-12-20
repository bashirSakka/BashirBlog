<?php
namespace Blog\Controllers;
use Blog\Core\Auth;
use Blog\Core\Controller;
use Blog\Core\LoginThrottle;
use Blog\Core\Mailer;
use Blog\Models\UserModel;

/** The email-address and delete-account forms on the Settings page. */
class Account extends Controller
{
    public function index()
    {
        $this->authGuard();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->back();
        }
        $this->requirePostCsrf();
        $userModel = new UserModel();
        $user = $userModel->getAboutInfo((int) $_SESSION['id']);

        switch ($_POST['action'] ?? '') {
            case 'resend_verification':
                $this->back($user->needsVerification() ? $this->resend($user) : null);
            case 'change_email':
                $this->back($this->passwordError($user, 'email') ?? $this->changeEmail($userModel, $user));
            case 'delete_account':
                $error = $this->passwordError($user, 'delete');
                if (!$error && $userModel->isLastAdmin((int) $user->getId())) {
                    $error = 'delete_last_admin';
                }
                if ($error) {
                    $this->back($error);
                }
                $userModel->deleteAccount((int) $user->getId());
                Auth::signOut();
                header('Location: ' . ROOT . 'Login?msg=account_deleted');
                exit;
        }
        $this->back();
    }

    private function changeEmail(UserModel $userModel, UserModel $user): string
    {
        $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || UserModel::tooLong(['email' => $email])) {
            return 'email_invalid';
        }
        $owner = $userModel->findByEmail($email);
        if ($owner && (int) $owner->getId() !== (int) $user->getId()) {
            return 'email_taken';
        }
        if (!VERIFY_EMAIL) {
            return $userModel->updateEmail((int) $user->getId(), $email) ? 'email_updated' : 'email_taken';
        }
        // The address changes only when the link sent to it is opened.
        return $this->limited($user) ?? (Mailer::sendEmailChange($user, $email) ? 'email_link_sent' : 'email_failed');
    }

    private function resend(UserModel $user): string
    {
        return $this->limited($user) ?? (Mailer::sendVerification($user) ? 'verify_sent' : 'email_failed');
    }

    /** Stops the forms from being used to flood someone's inbox. */
    private function limited(UserModel $user): ?string
    {
        $key = 'verify:' . $user->getId();
        if (LoginThrottle::isBlocked($key)) {
            return 'email_limit';
        }
        LoginThrottle::recordFailure($key);
        return null;
    }

    private function passwordError(UserModel $user, string $form): ?string
    {
        $key = 'confirm:' . $user->getId();
        if (LoginThrottle::isBlocked($key)) {
            return $form . '_blocked';
        }
        $password = $_POST['current_pass'] ?? null;
        if (is_string($password) && password_verify($password, $user->getPass())) {
            LoginThrottle::clear($key);
            return null;
        }
        LoginThrottle::recordFailure($key);
        return $form . '_wrong_password';
    }

    private function back(?string $message = null): never
    {
        header('Location: ' . ROOT . 'settings' . ($message ? '?msg=' . $message : ''));
        exit;
    }
}
