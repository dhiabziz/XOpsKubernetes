<?php

namespace app\core;

use PDO;
use app\exceptions\BaseException;

class Repository
{
    protected PDO $connection;

    public function __construct()
    {
        $this->connection = Application::$db::$connection;
    }

    public function execute(string $sqlQuery, array $params = []) 
    {   
        $tes = '';
        $statement = $this->connection->prepare($sqlQuery);
        foreach ($params as $key => $value) {
            $bindType = $this->getBindType($value);
            $statement->bindValue(":$key", $value, $bindType);
            $tes .= $key . ' = ' . $value . ' ';
        }
        
        try {
            $statement->execute();
        } catch (\PDOException $e) {
            throw new BaseException(500, $e->getMessage(), false, []);
            return false;
        }

        $errorInfo = $statement->errorInfo();

        // throw new BaseException(500, $sqlQuery . '\n' . $tes, false, []);

        // if ($errorInfo[0] !== '00000') {  // '00000' means success in SQLSTATE
        //     throw new BaseException(500, $errorInfo[2], false, []);   // Display the specific error message
        // } else {
        //     throw new BaseException(500, 'haha', false, []);
        // }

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