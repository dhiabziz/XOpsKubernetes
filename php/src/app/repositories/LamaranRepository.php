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

    public function isUserMelamar(int $user_id, int $lowongan_id) {
        $sqlQuery = "
            SELECT *
            FROM lamaran
            WHERE user_id = :user_id AND lowongan_id = :lowongan_id;
        ";
    
        $params = [
            'lowongan_id' => $lowongan_id,
            'user_id' => $user_id,
        ];
    
        //echo implode(',', $this->findOne($sqlQuery, $params)) ;
        if(($this->findOne($sqlQuery, $params))){
            //echo 'FALSEEEEEEEE';
            return FALSE;
        }
        else{
            //echo "TRUEEEEEEEEE";
            return TRUE;
        }
        
    }
    
}