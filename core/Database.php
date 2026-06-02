<?php

class Database
{
    private static ?PDO $connection = null;
    private static ?string $sqlMode = null;

    public static function connection(): PDO
    {
        if (self::$connection instanceof PDO) {
            return self::$connection;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            Config::get('DB_HOST'),
            Config::get('DB_PORT', '3306'),
            Config::get('DB_NAME'),
            Config::get('DB_CHARSET', 'utf8mb4')
        );

        self::$connection = new PDO($dsn, (string) Config::get('DB_USER'), (string) Config::get('DB_PASS'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);

        return self::$connection;
    }

    public static function sqlMode(): string
    {
        if (self::$sqlMode !== null) {
            return self::$sqlMode;
        }

        $stmt = self::connection()->query('SELECT @@SESSION.sql_mode AS sql_mode');
        $row = $stmt->fetch();
        self::$sqlMode = (string) ($row['sql_mode'] ?? '');

        return self::$sqlMode;
    }

    public static function isOnlyFullGroupByEnabled(): bool
    {
        return str_contains(strtoupper(self::sqlMode()), 'ONLY_FULL_GROUP_BY');
    }
}
