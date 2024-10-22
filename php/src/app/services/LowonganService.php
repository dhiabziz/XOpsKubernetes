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

    public function getAllLowongan()
    {
        return $this-> lowonganRepository->findAllLowongan(['page' => 1, 'limit' => 5]);
    }

    public function getLowonganByUserId(int $userId) {
        return $this-> lowonganRepository->findAllLowongan([':user_id' => $userId, 'page' => 1, 'limit' => 5]);
    }

    public function getLowongan(array $options = [])
    {
        return $this->lowonganRepository->getLowongan($options);
    }
}