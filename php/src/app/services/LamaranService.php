<?php

namespace app\services;

use app\core\Application;
use app\core\Service;
use app\exceptions\BaseException;
use app\exceptions\NotFoundException;
use app\repositories\LamaranRepository;

class LamaranService extends Service
{
    private LamaranRepository $lamaranRepository;
    
    public function __construct()
    {
        $this->lamaranRepository = new LamaranRepository();
    }

    public function getLamaranByLamaranId(int $lamaranId)
    {
        return $this->lamaranRepository->findLamaranByLamaranId($lamaranId);
    }

    public function getLamaranByLowonganId(int $lowonganId)
    {
        return $this->lamaranRepository->findLamaranByLowonganId($lowonganId);
    }

    public function getLamaran(array $options)
    {
        return $this->lamaranRepository->getLamaran($options);
    }

    public function createLamaran(array $data)
    {
        return $this->lamaranRepository->createLamaran($data);
    }

    public function getLamaranIdFromRequest()
    {
        $params = Application::$app->request->getPathParams();
        $lamaranId = $params[1];
        if(!is_numeric($lamaranId) || !preg_match('/^[0-9]+$/', $lamaranId)){
            throw new NotFoundException("Format ID salah!");
        }

        return $lamaranId;
    }

    public function updateLamaran(array $data)
    {
        $this->lamaranRepository->updateLamaran($data);
    }
}