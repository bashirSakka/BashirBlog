<?php
namespace Blog\Models;
use Blog\Core\Model;

/** Figures for the admin Overview page. "Recent" always means today and the six days before it. */
class StatsModel extends Model
{
    private const RECENT = 'created_at >= CURDATE() - INTERVAL 6 DAY';

    /** @return array<string,int> */
    public function totals(): array
    {
        $row = $this->get_row("SELECT
            (SELECT COUNT(*) FROM posts WHERE is_draft = 0) AS posts,
            (SELECT COUNT(*) FROM posts WHERE is_draft = 0 AND " . self::RECENT . ") AS recent_posts,
            (SELECT COUNT(*) FROM category) AS categories,
            (SELECT COUNT(DISTINCT category_id) FROM posts WHERE is_draft = 0) AS used_categories,
            (SELECT COUNT(*) FROM accounts WHERE status = 'user') AS users,
            (SELECT COUNT(DISTINCT p.user_id) FROM posts p
                JOIN accounts a ON a.id = p.user_id WHERE a.status = 'user' AND p.is_draft = 0) AS posting_users")[0];
        $totals = [];
        foreach (['posts', 'recent_posts', 'categories', 'used_categories', 'users', 'posting_users'] as $key) {
            $totals[$key] = (int) $row->$key;
        }
        return $totals;
    }

    /** Daily counts for the last seven days, oldest first; days without activity are 0. */
    public function activity(): array
    {
        // The day list comes from MySQL too, so it can't disagree with PHP's time zone.
        $today = new \DateTimeImmutable($this->get_row("SELECT CURDATE() AS today")[0]->today);
        $days = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->modify("-$i days");
            $days[$day->format('Y-m-d')] = ['label' => $day->format('D j'), 'posts' => 0, 'comments' => 0, 'likes' => 0];
        }
        foreach (['posts', 'comments', 'likes'] as $table) {
            $rows = $this->get_row(
                "SELECT DATE(created_at) AS day, COUNT(*) AS total FROM $table WHERE " . ($table === 'posts' ? 'is_draft = 0 AND ' : '') . self::RECENT . " GROUP BY DATE(created_at)"
            ) ?: [];
            foreach ($rows as $row) {
                if (isset($days[$row->day])) {
                    $days[$row->day][$table] = (int) $row->total;
                }
            }
        }
        return array_values($days);
    }

    public function latestPosts(int $limit = 5): array
    {
        return $this->get_row(
            "SELECT id, title, TIMESTAMPDIFF(SECOND, created_at, NOW()) AS age
             FROM posts WHERE is_draft = 0 ORDER BY created_at DESC, id DESC LIMIT " . $limit
        ) ?: [];
    }

    public static function ago(int $seconds): string
    {
        foreach (['year' => 31536000, 'month' => 2592000, 'week' => 604800, 'day' => 86400, 'hour' => 3600, 'minute' => 60] as $unit => $size) {
            if ($seconds >= $size) {
                $n = intdiv($seconds, $size);
                return $n . ' ' . $unit . ($n === 1 ? '' : 's') . ' ago';
            }
        }
        return 'Just now';
    }
}
