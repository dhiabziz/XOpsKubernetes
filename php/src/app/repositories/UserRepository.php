<?php

namespace app\repositories;
use app\core\Repository;

class UserRepository extends Repository
{
    public function findUserById(int $user_id)
    {
        $sqlQuery = "
            SELECT * 
            FROM user
            WHERE user_id = :user_id;
        ";
        $params = [
            'user_id' => $user_id
        ];

        return $this->findOne($sqlQuery, $params);
    }

    public function createUser(int $user_id, string $email, string $phonenumber, string $password)
    {
        $sqlQuery = "
            INSERT INTO user (user_id, email, phonenumber, password)
            VALUES (:user_id, :email, :phonenumber, :password);
        ";
        $params = [
            'user_id' => $user_id,
            'email' => $email,
            'phonenumber' => $phonenumber,
            'password' => $password
        ];
           
        return $this->execute($sqlQuery, $params);
    }

    public function findUserByEmailorPhone(string $email, string $phonenumber)
    {
        $sqlQuery = "
            SELECT *
            FROM user
            WHERE email = :email
            OR phomemumber = :phonenumber;
        ";
        $params = [
            'email' => $email,
            'phonenumber' => $phonenumber
        ];

        return $this->execute($sqlQuery, $params);
    }

}