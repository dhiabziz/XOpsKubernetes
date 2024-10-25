<?php

namespace app\core;

use PDO;

class Database
{
    public static PDO $connection;
    public function __construct($config)
    {
        $username = $config['username'] ?? '';
        $password = $config['password'] ?? $config['rootPassword'] ?? '';
        $db_name = $config['database'] ?? 'linkinpurrydb';
        $host = $config['host'] ?? '127.0.0.1';
        $port = $config['port'] ?? '3306';        
        $dsn = "mysql:dbname=$db_name;host=$host;port=$port;";

        self::$connection = new PDO($dsn,$username,$password);
        self::$connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }   
}