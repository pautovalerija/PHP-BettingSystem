<?php
namespace App;

use PDO;
use PDOException;

class Database
{
    public static function connect(): PDO
    {
        try {
            return new PDO(
                "mysql:host=MySQL-8.4;port=3306;dbname=phptest;charset=utf8",
                "root",
                "",
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );
        } catch (PDOException $e) {
            die('DB connection error: ' . $e->getMessage());
        }
    }
}