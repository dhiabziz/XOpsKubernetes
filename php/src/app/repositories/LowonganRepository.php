<?php

namespace app\repositories;
use app\core\Repository;
use app\exceptions\BaseException;
use Exception;

class LowonganRepository extends Repository
{
    private int $limit = 5;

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

    public function getLowongan(array $options)
    {
        $sqlQuery = "SELECT * FROM lowongan";

        
        $searchCond = "";
        
        $setSearchWord = (isset($options['search']) && $options['search'] !== '');
        $setLocationType = (isset($options['locationType']) && $options['locationType'] !== '');
        $setJobType = (isset($options['jobType']) && $options['jobType'] !== '');
        $setCompanyId = (isset($options['companyId']) && $options['companyId'] !== '');

        if ($setSearchWord || $setLocationType || $setJobType || $setCompanyId) {
            $searchCond = " WHERE ";
            
            $firstCond = true;
            if ($setLocationType) {
                $locationTypes = explode(',', $options['locationType']);
                $searchCond .= "(jenis_lokasi = '" . $locationTypes[0] . "'";
                array_shift($locationTypes);
                
                foreach ($locationTypes as $locationType) {
                    $searchCond .= " OR jenis_lokasi = '" . $locationType . "'";
                }
                
                $searchCond .= ") ";
                $firstCond = false;
            }

            if ($setJobType) {
                if (!$firstCond) {
                    $searchCond .= "AND ";
                }

                $jobTypes = explode(',', $options['jobType']);
                $searchCond .= "(jenis_pekerjaan = '" . $jobTypes[0] . "'";
                array_shift($jobTypes);

                foreach ($jobTypes as $jobType) {
                    $searchCond .= " OR jenis_pekerjaan = '" . $jobType . "'";
                }
                
                $searchCond .= ") ";
                $firstCond = false;
            }

            if ($setSearchWord) {
                if (!$firstCond) {
                    $searchCond .= "AND ";
                }

                $searchWord = $options['search'];
                $searchCond .= "(posisi LIKE '%" . $searchWord . "%'";
                
                $searchCond .= ") ";
                $firstCond = false;
            }

            if ($setCompanyId) {
                if (!$firstCond) {
                    $searchCond .= "AND ";
                }

                $searchWord = $options['companyId'];

                $searchCond .= "(company_id = " . $searchWord . ")";
                $firstCond = false;
            }
        }

        $sortCond = "";
        if (isset($options['date']) && $options['date'] !== '') {
            $sortCond = " ORDER BY created_at " . strtoupper($options['date']);
        }

        $limitCond = " LIMIT " . $this->limit;
        if (isset($options['page']) && $options['page'] !== '') {
            $pageNumber = intval($options['page']);
            $offset = ($pageNumber - 1) * $this->limit;
            $limitCond .= " OFFSET " . $offset;
        }

        $sqlQuery = $sqlQuery . $searchCond . $sortCond . $limitCond . ";";
        return $this->findAll($sqlQuery);
    }

    public function updateLowongan(array $data)
    {
        $sqlQuery = "UPDATE lowongan";
        
        $updateCond = " SET 
            posisi = :posisi,
            is_open = :is_open,
            jenis_pekerjaan = :jenis_pekerjaan,
            jenis_lokasi = :jenis_lokasi,
            deskripsi = :deskripsi";

        $selectCond = " WHERE lowongan_id = :lowongan_id";

        $params = [
            'posisi' => $data['posisi'],
            'is_open' => $data['is_open'],
            'jenis_pekerjaan' => $data['jenis_pekerjaan'],
            'jenis_lokasi' => $data['jenis_lokasi'],
            'deskripsi' => $data['deskripsi'],
            'lowongan_id' => $data['lowongan_id'],
        ];

        $sqlQuery = $sqlQuery . $updateCond . $selectCond . ";";

        $this->save($sqlQuery, $params);
    }

    public function deleteLowonganById(int $lowonganId)
    {
        
        $sqlQuery = "DELETE FROM lowongan";
        $deleteCond = " WHERE lowongan_id = :lowongan_id";

        $params = [
            'lowongan_id' => $lowonganId
        ];

        $sqlQuery = $sqlQuery . $deleteCond . ';';
        $this->save($sqlQuery, $params);
    }

    public function createLowongan(array $data)
    {
        $sqlQuery = "INSERT INTO lowongan (company_id, posisi, deskripsi, jenis_pekerjaan, jenis_lokasi, is_open, created_at, updated_at)";
        $createCond = " VALUES (:company_id, :posisi, :deskripsi, :jenis_pekerjaan, :jenis_lokasi, :is_open, NOW(), NOW())";

        $params = [
            'company_id' => $data['company_id'],
            'posisi' => $data['posisi'],
            'is_open' => $data['is_open'],
            'jenis_pekerjaan' => $data['jenis_pekerjaan'],
            'jenis_lokasi' => $data['jenis_lokasi'],
            'deskripsi' => $data['deskripsi'],
        ];

        $sqlQuery = $sqlQuery . $createCond . ';';
        $this->save($sqlQuery, $params);
    }

    public function getLowonganHistory(int $userId, array $options = [])
    {
        $sqlQuery = "
            SELECT lowongan.*, lamaran.status, lamaran.created_at
            FROM lamaran
            JOIN lowongan ON lamaran.lowongan_id = lowongan.lowongan_id 
            WHERE lamaran.user_id = :user_id
            ORDER BY lamaran.created_at DESC;
        ";

        $params = [
            'user_id' => $userId,
        ];

        return $this->findAll($sqlQuery, $params);
    }
}