<?php
// Brings an existing blog database up to database/schema.sql. Back it up first, then run:
//   php database/upgrade.php
// Safe to run again: steps already done are skipped.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
require __DIR__ . '/../src/app/core/config.php';

$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$has = function (string $what, string $table, string $name) use ($db): bool {
    [$view, $column] = $what === 'column' ? ['COLUMNS', 'COLUMN_NAME'] : ['STATISTICS', 'INDEX_NAME'];
    $query = $db->prepare("SELECT COUNT(*) FROM information_schema.$view WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND $column = ?");
    $query->execute([$table, $name]);
    return (int) $query->fetchColumn() > 0;
};

if (!$has('column', 'posts', 'is_draft')) {
    $db->exec('ALTER TABLE posts ADD COLUMN is_draft TINYINT NOT NULL DEFAULT 0 AFTER image_name');
    echo "Added posts.is_draft\n";
}
if (!$has('column', 'accounts', 'email_verified_at')) {
    $db->exec('ALTER TABLE accounts ADD COLUMN email_verified_at DATETIME DEFAULT NULL');
    // People who already had an account are not asked to confirm their address.
    $db->exec('UPDATE accounts SET email_verified_at = NOW()');
    echo "Added accounts.email_verified_at\n";
}
if (!$has('index', 'accounts', 'unique_email')) {
    $duplicates = $db->query('SELECT email FROM accounts GROUP BY email HAVING COUNT(*) > 1')->fetchAll(PDO::FETCH_COLUMN);
    if ($duplicates) {
        fwrite(STDERR, "These emails have more than one account. Fix them, then run this again:\n  " . implode("\n  ", $duplicates) . "\n");
        exit(1);
    }
    $db->exec('ALTER TABLE accounts ADD UNIQUE KEY unique_email (email)');
    echo "Emails are now unique\n";
}
echo "The database is up to date.\n";
