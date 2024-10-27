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

    public function updateUser(array $data)
    {
        $sqlQuery = "UPDATE user";
        
        $updateCond = " SET 
            nama = :nama
        ";

        $selectCond = " WHERE user_id = :user_id";

        $params = [
            'nama' => $data['username'],
            'user_id' => $data['user_id']
        ];

        $sqlQuery = $sqlQuery . $updateCond . $selectCond . ";";

        $this->save($sqlQuery, $params);

        $sqlQuery = "UPDATE companydetail";
        
        $updateCond = " SET 
            lokasi = :lokasi,
            about = :about
        ";

        $selectCond = " WHERE user_id = :user_id";

        $params = [
            'lokasi' => $data['location'],
            'about' => $data['about'],
            'user_id' => $data['user_id']
        ];

        $sqlQuery = $sqlQuery . $updateCond . $selectCond . ";";

        $this->save($sqlQuery, $params);
    }
}