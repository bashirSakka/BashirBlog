<?php
namespace Blog\Core;

use Blog\Models\UserModel;

/** The plain-text emails this site sends, through PHP's mail(). */
class Mailer
{
    public static function send(string $to, string $subject, string $body): bool
    {
        $headers = [
            'From' => 'The.Blog <' . MAIL_FROM . '>',
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];
        // Some hosts switch mail() off.
        $sent = function_exists('mail') && @mail($to, $subject, str_replace("\n", "\r\n", $body), $headers);
        if (!$sent) {
            error_log("Mailer: the server could not send \"$subject\".");
        }
        return $sent;
    }

    public static function sendVerification(UserModel $user): bool
    {
        return self::send($user->getEmail(), 'Confirm your email address', "Hello {$user->getName()},\n\n"
            . "To confirm this address for your account on The.Blog, open this link within 24 hours:\n\n"
            . Auth::verifyLink($user) . "\n\n"
            . "If you didn't sign up, ignore this email.\n");
    }

    public static function sendEmailChange(UserModel $user, string $newEmail): bool
    {
        return self::send($newEmail, 'Confirm your new email address', "Hello {$user->getName()},\n\n"
            . "To use this address for your account on The.Blog, open this link within 24 hours:\n\n"
            . Auth::emailChangeLink($user, $newEmail) . "\n\n"
            . "If this wasn't you, ignore this email. Nothing will change.\n");
    }
}
