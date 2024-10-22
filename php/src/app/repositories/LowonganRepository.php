<?php

namespace app\repositories;
use app\core\Repository;
use app\core\Application;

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

        if ($setSearchWord || $setLocationType || $setJobType) {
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
                $searchCond .= "(posisi LIKE '" . $searchWord . "%'";
                
                $searchCond .= ") ";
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
}