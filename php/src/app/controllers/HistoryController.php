<?php

namespace app\controllers;
use app\core\Application;
use app\core\Controller;
use app\exceptions\BaseException;
use app\services\LowonganService;
use app\services\UserService;
use app\services\LamaranService;

class HistoryController extends Controller {

    private LowonganService $lowonganService;
    private UserService $userService;

    public function __construct()
    {
        $this->viewPageDir = 'home';
        $this->lowonganService = new LowonganService();
        $this->userService = new UserService();
    }
    
   
    public function index()
    {
        $data = $this->lowonganData();
        $this->render('index', $data);
    }

    public function lowonganData($options = [])
    {
        $result = $this->lowonganService->getLowonganHistory($_SESSION['user_id'], $options);
        $data = [];

        
        foreach ($result as $row)
        {
            $lowongan['lowonganId'] = $row['lowongan_id'];
            $lowongan['jobTitle'] = $row['posisi'];
            $lowongan['jobType'] = $row['jenis_pekerjaan'];
            $lowongan['locationType'] = ucfirst($row['jenis_lokasi']);
            $createdAt = new \DateTime($row['created_at']);
            $lowongan['createdAt'] = $createdAt->format('M d, Y g:i A');
            $lowongan['status'] = $row['status'];
            
            $company = $this->userService->getUserById($row['company_id']);
            $lowongan['company'] = $company['nama'];

            $data[] = $lowongan;
        }
        
        return $data;
    }
}