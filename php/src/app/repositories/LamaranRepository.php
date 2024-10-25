<?php

namespace app\repositories;
use app\core\Repository;

class LamaranRepository extends Repository
{
    private int $limit = 5;

    public function findLamaranByLamaranId(int $lamaran_id)
    {
        $sqlQuery = "
            SELECT *
            FROM lamaran
            WHERE lamaran_id = :lamaran_id;
        ";

        $params = [
            'lamaran_id' => $lamaran_id
        ];

        return $this->findOne($sqlQuery, $params);
    }

    public function findLamaranByLowonganId(int $lowongan_id)
    {
        $sqlQuery = "
            SELECT *
            FROM lamaran
            WHERE lowongan_id = :lowongan_id;
        ";

        $params = [
            'lowongan_id' => $lowongan_id
        ];

        return $this->findOne($sqlQuery, $params);
    }

    public function getLamaran(array $params)
    {
        $sqlQuery = "
            SELECT *
            FROM lamaran
        ";

        if (empty($params)) {
            return $this->findAll($sqlQuery);
        }

        $selection = "WHERE ";
        $firstKey = array_key_first($params);
        $selection .= $firstKey . " = :" . $firstKey;

        array_shift($params);

        foreach ($params as $key => $value) {
            $selection = " AND " . $key . " = :" . $key;
        }

        $sqlQuery = $sqlQuery . $selection . ';';
        return $this->findAll($sqlQuery, $params);
    }

    public function isUserMelamar(int $user_id) {
       
        $sqlQuery = "
            SELECT lowongan.*, user.nama, lamaran.status
            FROM lamaran
            JOIN lowongan ON lamaran.lowongan_id = lowongan.lowongan_id 
            JOIN user ON user.user_id = lowongan.company_id 
            WHERE lamaran.user_id = :user_id;
        ";
    
        $params = [
            'user_id' => $user_id,
        ];


    
        return $this->findAll($sqlQuery, $params);
                
    }
    
}