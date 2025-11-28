<?php
namespace App\Config;

class Database
{
    public static function getPdo()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $db = getenv('DB_NAME') ?: 'secretsanta';
        $user = getenv('DB_USER') ?: 'root';
        $pass = getenv('DB_PASS') ?: '';
        $port = getenv('DB_PORT') ?: 3306;
        $dsn = "mysql:host={$host};dbname={$db};port={$port};charset=utf8mb4";
        $attempts = 0;
        $maxAttempts = 10;
        $lastException = null;
        while ($attempts < $maxAttempts) {
            try {
                $pdo = new \PDO($dsn, $user, $pass, [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]);
                return $pdo;
            } catch (\PDOException $e) {
                $lastException = $e;
                $attempts++;
                sleep(1);
            }
        }
        throw $lastException;
    }
}
