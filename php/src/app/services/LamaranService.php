<?php

namespace app\services;

use app\core\Application;
use app\core\Service;
use app\repositories\LamaranRepository;

class LamaranService extends Service
{
    private LamaranRepository $lamaranRepository;
    private string $uploadDir;

    public function __construct()
    {
        $this->lamaranRepository = new LamaranRepository();
        $this->uploadDir = Application::$BASE_PATH . '/assets';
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
        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['message' => 'File upload error or no file provided.']);
            return;
        }

        $file = $_FILES['file'];
        $fileName = basename($file['name']);
        $targetFilePath = $this->uploadDir . $fileName;

        if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            echo json_encode(['message' => 'File uploaded successfully!']);
        } else {
            echo json_encode(['message' => 'Error moving uploaded file.']);
        }

        return $this->lamaranRepository->createLamaran($data);
    }
}