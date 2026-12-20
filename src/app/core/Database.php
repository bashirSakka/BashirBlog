<?php
namespace Blog\Core;
use PDO;
trait Database
{
    /** One connection per request, shared by every model. */
    private static ?PDO $connection = null;

    protected function connect(): PDO
    {
        if (self::$connection === null) {
            $string = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
            self::$connection = new PDO($string, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        }
        return self::$connection;
    }
    public function get_row($sql, $data = [])
    {
        $stmt = $this->connect()->prepare($sql);
        $stmt->execute($data);
        // Writes (INSERT/UPDATE/DELETE) have no result set; fetching would throw.
        if ($stmt->columnCount() === 0) {
            return false;
        }
        $result = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, static::class);
        return count($result) > 0 ? $result : false;
    }
}
