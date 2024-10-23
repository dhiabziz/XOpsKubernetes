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

    public function findCompanyDetailById(int $user_id)
    {
        $sqlQuery = "
            SELECT * 
            FROM companydetail
            WHERE user_id = :user_id;
        ";
        $params = [
            'user_id' => $user_id
        ];

        return $this->findOne($sqlQuery, $params);
    }
}