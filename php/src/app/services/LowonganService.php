<?php

namespace app\services;
use app\core\Service;
use app\core\Application;
use app\exceptions\BadRequestException;
use app\exceptions\NotFoundException;
use app\exceptions\BaseException;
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
        return $this->lowonganRepository->findAllLowongan(['page' => 1, 'limit' => 5]);
    }

    public function getLowonganByUserId(int $userId)
    {
        return $this->lowonganRepository->findLowonganByCompanyId($userId);
    }

    public function getLowonganByLowonganId(int $lowonganId)
    {
        return $this->lowonganRepository->findLowonganByLowonganId($lowonganId);
    }

    public function getLowongan(array $options = [])
    {
        return $this->lowonganRepository->getLowongan($options);
    }

    public function updateLowongan(array $data)
    {
        $this->lowonganRepository->updateLowongan($data);
    }

    public function deleteLowongan(int $lowonganId)
    {
        if(!is_numeric($lowonganId) || !preg_match('/^[0-9]+$/', $lowonganId)){
            throw new BadRequestException("ID lowongan tidak valid");
        }
        
        $lowongan = $this->getLowonganByLowonganId($lowonganId);
        if(empty($lowongan)){
            throw new NotFoundException("Tidak ditemukan lowongan dengan ID tersebut");
        }

        $this->lowonganRepository->deleteLowonganById($lowonganId);
    }

    public function createLowongan(array $data)
    {
        $this->lowonganRepository->createLowongan($data);
    }

    public function getLowonganHistory(int $userId, array $options = [])
    {
        return $this->lowonganRepository->getLowonganHistory($userId);
    }

    public function getLowonganIdFromRequest()
    {
        $params = Application::$app->request->getPathParams();
        $lowonganId = $params[0];
        if(!is_numeric($lowonganId) || !preg_match('/^[0-9]+$/', $lowonganId)){
            throw new NotFoundException("Format ID salah!");
        }

        return $lowonganId;
    }
}