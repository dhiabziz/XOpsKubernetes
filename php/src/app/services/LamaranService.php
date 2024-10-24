<?php

namespace app\services;
use app\core\Service;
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

    public function isUserMelamar(int $user_id, int $lowongan_id) {
        return $this->lamaranRepository->isUserMelamar($user_id, $lowongan_id);
    }
}
