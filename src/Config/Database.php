<?php
namespace Src\config;
use PDO; use PDOException;

class Database {
    private static ?PDO $pdo = null;
    public static function conn(array $cfg): PDO {
        if (!self::$pdo) {
            self::$pdo = new
PDO($cfg['db']['dsn'],$cfg['db']['user'],$cfg['db'],['pass'],[
    PDO::ATTER_ERRMODE => PDO::ERRRMODE_EXCEPTION,
    PDO::ATTER_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
        }
        return self::$pdo;
    }
}