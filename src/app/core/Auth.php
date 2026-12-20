<?php
namespace Blog\Core;

use Blog\Models\UserModel;

/**
 * Sign-in state: the session, the "Remember me" cookie and the links sent by email.
 *
 * Cookies and links are signed, not stored, so they need no database table. The
 * signature covers the account's password hash, so changing the password cancels
 * every remembered device and every unused reset link.
 */
class Auth
{
    private const COOKIE = 'blog_remember';
    private const REMEMBER_SECONDS = 30 * 86400;
    public const RESET_SECONDS = 3600;
    private const VERIFY_SECONDS = 86400;

    public static function signIn(UserModel $user, bool $remember = false): void
    {
        // A fresh ID on sign-in stops session fixation; the old CSRF token goes with it.
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);
        $_SESSION['id'] = $user->getId();
        $_SESSION['status'] = $user->getStatus();
        if ($remember) {
            self::remember($user);
        } else {
            self::forget();
        }
    }

    /**
     * Runs on every request. Reloads the signed-in account, so a ban, a deletion or a changed role
     * takes effect at once, and signs a returning visitor back in from the cookie.
     */
    public static function restore(): void
    {
        if (isset($_SESSION['id'])) {
            $user = (new UserModel())->getAboutInfo((int) $_SESSION['id']);
            if ($user && !$user->isBanned()) {
                $_SESSION['status'] = $user->getStatus();
                return;
            }
            self::signOut();
            return;
        }
        $cookie = $_COOKIE[self::COOKIE] ?? null;
        if (!is_string($cookie)) {
            return;
        }
        [$id, $expires, $signature] = explode('.', $cookie, 3) + ['', '', ''];
        $user = self::verified('remember', $id, $expires, $signature);
        if (!$user || $user->isBanned()) {
            self::forget();
            return;
        }
        session_regenerate_id(true);
        $_SESSION['id'] = $user->getId();
        $_SESSION['status'] = $user->getStatus();
    }

    /** Ends the session but keeps an empty one, so messages and forms still work. */
    public static function signOut(): void
    {
        self::forget();
        session_unset();
        session_regenerate_id(true);
    }

    /** Re-issues this device's cookie after a password change, if it had one. */
    public static function refreshRemembered(int $id): void
    {
        $user = isset($_COOKIE[self::COOKIE]) ? (new UserModel())->getAboutInfo($id) : null;
        if ($user) {
            self::remember($user);
        }
    }

    public static function forget(): void
    {
        if (isset($_COOKIE[self::COOKIE])) {
            self::setCookie('', time() - 86400);
        }
    }

    public static function resetLink(UserModel $user): string
    {
        $expires = time() + self::RESET_SECONDS;
        return ROOT . 'ResetPassword?' . http_build_query([
            'id' => $user->getId(),
            'expires' => $expires,
            'token' => self::sign('reset', $user, $expires),
        ]);
    }

    /** The account a reset link belongs to, or null when it is invalid, used or expired. */
    public static function userFromReset($id, $expires, $token): ?UserModel
    {
        return self::verified('reset', $id, $expires, $token);
    }

    public static function verifyLink(UserModel $user): string
    {
        $expires = time() + self::VERIFY_SECONDS;
        return ROOT . 'VerifyEmail?' . http_build_query([
            'id' => $user->getId(),
            'expires' => $expires,
            'token' => self::sign('verify', $user, $expires, $user->getEmail()),
        ]);
    }

    public static function emailChangeLink(UserModel $user, string $newEmail): string
    {
        $expires = time() + self::VERIFY_SECONDS;
        return ROOT . 'VerifyEmail?' . http_build_query([
            'id' => $user->getId(),
            'expires' => $expires,
            'email' => $newEmail,
            'token' => self::sign('email', $user, $expires, $user->getEmail() . '|' . $newEmail),
        ]);
    }

    /** The account whose address a link confirms, or null. $newEmail is set when the link changes the address. */
    public static function userFromVerify($id, $expires, $token, ?string $newEmail): ?UserModel
    {
        return $newEmail === null
            ? self::verified('verify', $id, $expires, $token, fn(UserModel $user) => $user->getEmail())
            : self::verified('email', $id, $expires, $token, fn(UserModel $user) => $user->getEmail() . '|' . $newEmail);
    }

    private static function remember(UserModel $user): void
    {
        $expires = time() + self::REMEMBER_SECONDS;
        self::setCookie($user->getId() . '.' . $expires . '.' . self::sign('remember', $user, $expires), $expires);
    }

    private static function setCookie(string $value, int $expires): void
    {
        setcookie(self::COOKIE, $value, [
            'expires' => $expires,
            'path' => parse_url(ROOT, PHP_URL_PATH) ?: '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        ]);
    }

    private static function verified(string $purpose, $id, $expires, $signature, ?callable $extra = null): ?UserModel
    {
        if (
            !is_string($id) || !ctype_digit($id) || !is_string($expires) || !ctype_digit($expires)
            || !is_string($signature) || (int) $expires < time()
        ) {
            return null;
        }
        $user = (new UserModel())->getAboutInfo((int) $id);
        return $user && hash_equals(self::sign($purpose, $user, (int) $expires, $extra ? $extra($user) : ''), $signature) ? $user : null;
    }

    private static function sign(string $purpose, UserModel $user, int $expires, string $extra = ''): string
    {
        $parts = [$purpose, $user->getId(), $expires, $user->getPass()];
        if ($extra !== '') {
            $parts[] = $extra;
        }
        return hash_hmac('sha256', implode('|', $parts), self::key());
    }

    /** This site's signing key, created on first use. Git ignores the file. */
    private static function key(): string
    {
        static $key = null;
        if ($key !== null) {
            return $key;
        }
        // A .php file, so that opening it in a browser shows nothing.
        $file = __DIR__ . '/secret.local.php';
        if (!is_file($file)) {
            $temp = $file . '.' . bin2hex(random_bytes(6)) . '.php';
            $code = "<?php\nreturn '" . bin2hex(random_bytes(32)) . "';\n";
            if (@file_put_contents($temp, $code, LOCK_EX) === false) {
                throw new \RuntimeException('Cannot write the signing key to ' . $file);
            }
            if (is_file($file) || !@rename($temp, $file)) {
                @unlink($temp); // another request created it first
            }
        }
        $key = require $file;
        if (!is_string($key) || strlen($key) < 32) {
            throw new \RuntimeException('The signing key in ' . $file . ' is not valid.');
        }
        return $key;
    }
}
