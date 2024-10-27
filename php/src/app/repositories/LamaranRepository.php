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
            JOIN user ON user.user_id = lamaran.user_id
            WHERE lowongan_id = :lowongan_id;
        ";

        $params = [
            'lowongan_id' => $lowongan_id
        ];

        return $this->findAll($sqlQuery, $params);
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

        $selection = "WHERE (";
        $firstKey = array_key_first($params);
        $selection .= $firstKey . " = :" . $firstKey;

        foreach ($params as $key => $value) {
            if ($key !== $firstKey) {
                $selection .= " AND " . $key . " = :" . $key;
            }
        }

        $sqlQuery = $sqlQuery . $selection . ');';

        return $this->findAll($sqlQuery, $params);
    }

    public function createLamaran(array $data)
    {
        $sqlQuery = "INSERT INTO lamaran (user_id, lowongan_id, cv_path";
        if (isset($data['video_path'])) {
            $sqlQuery .= ", video_path";
        }
        $sqlQuery .= ')';

        $createCond = " VALUES (:user_id, :lowongan_id, :cv_path";
        if (isset($data['video_path'])) {
            $createCond .= ", :video_path";
        }
        $createCond .= ')';

        $params = [
            'user_id' => $data['user_id'],
            'lowongan_id' => $data['lowongan_id'],
            'cv_path' => $data['cv_path'],
        ];

        if (isset($data['video_path'])) {
            $params['video_path'] = $data['video_path'];
        }

        $sqlQuery = $sqlQuery . $createCond . ';';
        $this->save($sqlQuery, $params);
    }

    public function updateLamaran($data)
    {
        $sqlQuery = "UPDATE lamaran";
        
        $updateCond = " SET 
            status = :status,
            status_reason = :status_reason";

        $selectCond = " WHERE lamaran_id = :lamaran_id";

        $params = [
            'status' => $data['status'],
            'status_reason' => $data['status_reason'],
            'lamaran_id' => $data['lamaran_id']
        ];

        $sqlQuery = $sqlQuery . $updateCond . $selectCond . ";";

        $this->save($sqlQuery, $params);
    }
}