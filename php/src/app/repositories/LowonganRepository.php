<?php

namespace app\repositories;
use app\core\Repository;
use app\core\Application;

class LowonganRepository extends Repository
{
    public function findLowonganByLowonganId(int $lowongan_id)
    {
        $sqlQuery = "
            SELECT *
            FROM lowongan
            WHERE lowongan_id = :lowongan_id;
        ";

        $params = [
            'lowongan_id' => $lowongan_id
        ];

        return $this->findOne($sqlQuery, $params);
    }

    public function findLowonganByCompanyId(int $company_id)
    {
        $sqlQuery = "
            SELECT *
            FROM lowongan
            WHERE company_id = :company_id;
        ";

        $params = [
            'company_id' => $company_id
        ];

        return $this->findAll($sqlQuery, $params);
    }

    public function findAllLowongan()
    {
        $sqlQuery = "
            SELECT *
            FROM lowongan
        ";

        return $this->findAll($sqlQuery);
    }

    public function getAllLowongan(array $options)
    {
        
    }
}