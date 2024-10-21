<?php

namespace app\core;

use PDO;

class Repository
{
    protected PDO $connection;

    public function __construct()
    {
        $this->connection = Application::$db::$connection;
    }

    public function execute(string $sqlQuery, array $params = []) 
    {
        $statement = $this->connection->prepare($sqlQuery);
        foreach ($params as $key => $value) {
            $bindType = $this->getBindType($value);
            $statement->bindParam(":$key", $value, $bindType);
        }

        $statement->execute();
        return $statement;
    }

    public function findOne(string $sqlQuery, array $params) 
    {
        $statement = $this->execute($sqlQuery, $params);
        return $statement->fetch(PDO::FETCH_ASSOC);
    }

    public function findAll(string $sqlQuery, array $params = []) 
    {
        $statement = $this->execute($sqlQuery, $params);
        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function save(string $sqlQuery, array $params) 
    {
        $this->execute($sqlQuery, $params);
    }

    public function getBindType($value): int
    {
        switch (true)
        {
            case is_int($value):
                return PDO::PARAM_INT;
            case is_bool($value):
                return PDO::PARAM_BOOL;
            case is_null($value):
                return PDO::PARAM_NULL;
            default:
                return PDO::PARAM_STR;
        }
    }
}