<?php
namespace Blog\Core;

/** Counts failed logins in small temp files, so no database table is needed. */
class LoginThrottle
{
    private const WINDOW = 900; // 15 minutes
    private const MAX_PER_ACCOUNT = 5; // same email from the same address
    private const MAX_PER_IP = 30; // any email from the same address

    public static function isBlocked(string $email): bool
    {
        return count(self::recent(self::accountFile($email))) >= self::MAX_PER_ACCOUNT
            || count(self::recent(self::ipFile())) >= self::MAX_PER_IP;
    }

    public static function recordFailure(string $email): void
    {
        foreach ([self::accountFile($email), self::ipFile()] as $file) {
            $handle = @fopen($file, 'c+');
            if (!$handle) {
                error_log('LoginThrottle: cannot write ' . $file);
                continue;
            }
            flock($handle, LOCK_EX);
            $times = self::parse((string) stream_get_contents($handle));
            $times[] = time();
            ftruncate($handle, 0);
            rewind($handle);
            fwrite($handle, implode("\n", $times));
            fclose($handle); // also releases the lock
        }
    }

    public static function clear(string $email): void
    {
        $file = self::accountFile($email);
        if (is_file($file)) {
            @unlink($file);
        }
    }

    private static function recent(string $file): array
    {
        return is_file($file) ? self::parse((string) @file_get_contents($file)) : [];
    }

    private static function parse(string $contents): array
    {
        $cutoff = time() - self::WINDOW;
        return array_filter(array_map('intval', explode("\n", $contents)), fn($t) => $t > $cutoff);
    }

    private static function accountFile(string $email): string
    {
        return self::path('account|' . self::ip() . '|' . strtolower($email));
    }

    private static function ipFile(): string
    {
        return self::path('ip|' . self::ip());
    }

    private static function ip(): string
    {
        return $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }

    private static function path(string $key): string
    {
        return sys_get_temp_dir() . '/blog_login_' . hash('sha256', __DIR__ . '|' . $key);
    }
}
