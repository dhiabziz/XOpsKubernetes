<?php

namespace app\services;
use app\core\Service;
use app\repositories\LowonganRepository;

class LowonganService extends Service
{
    private LowonganRepository $lowonganRepository;

    public function __construct()
    {
        $this->lowonganRepository = new LowonganRepository();
    }

    public function getLowonganByLowonganId(int $lowongan_id)
    {
        return $this->lowonganRepository->findLowonganByLowonganId($lowongan_id);
    }

    public function getLowonganByUserId(int $company_id)
    {
        return $this->lowonganRepository->findLowonganByCompanyId($company_id);
    }

    public function getAllLowongan()
    {
        return $this-> lowonganRepository->findAllLowongan();
    }

    public function getAllLowonganOrderByLatest()
    {
        return $this-> lowonganRepository->findAllLowonganOrderByLatest();
    }
}