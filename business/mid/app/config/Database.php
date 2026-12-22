<?php
class Database
{
    // XAMPP defaults: user "root", empty password
    private static $host = 'localhost';
    private static $name = 'parcelpaiso';
    private static $user = 'root';
    private static $pass = '';
    private static $pdo = null;

    public static function connect()
    {
        if (self::$pdo === null) {
            $dsn = 'mysql:host=' . self::$host . ';dbname=' . self::$name . ';charset=utf8mb4';
            self::$pdo = new PDO($dsn, self::$user, self::$pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$pdo;
    }
}
