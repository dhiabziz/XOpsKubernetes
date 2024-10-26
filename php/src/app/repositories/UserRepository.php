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

    public function createUser($data)
    {
        $sqlQuery = "
            INSERT INTO user (email, password, role, nama)
            VALUES (:email, :password, :role, :nama);
        ";

        $params = [
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => $data['role'],
            'nama' => $data['nama']
        ];
           
        $this->execute($sqlQuery, $params);
        $newUser = $this->getMostRecentUser();

        if ($data['role'] !== 'company') {
            return;
        }

        $sqlQuery = "
            INSERT INTO companydetails (user_id, lokasi, about)
            VALUES (:user_id, :lokasi, :about);
        ";

        $params = [
            'user_id' => $newUser['user_id'],
            'lokasi' => $data['lokasi'],
            'about' => $data['about']
        ];

        $this->execute($sqlQuery, $params);
        return $newUser;
    }

    public function getMostRecentUser()
    {
        $sqlQuery = "
            SELECT *
            FROM user
            WHERE user_id = (SELECT MAX(user_id) FROM user);
        ";

        return $this->findOne($sqlQuery, []);
    }

    public function findUserByEmail(string $email)
    {
        $sqlQuery = "
            SELECT *
            FROM user
            WHERE email = :email
        ";
        $params = [
            'email' => $email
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