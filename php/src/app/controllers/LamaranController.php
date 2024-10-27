<?php

namespace app\controllers;
use app\core\Controller;
use app\exceptions\BaseException;
use app\services\LamaranService;
use app\services\LowonganService;
use app\services\UserService;
use app\core\Request;

class LamaranController extends Controller {

    private LamaranService $lamaranService;
    private LowonganService $lowonganService;
    private UserService $userService;

    public function __construct()
    {
        $this->viewPageDir = 'lamaran';
        $this->lamaranService = new LamaranService();
        $this->lowonganService = new LowonganService();
        $this->userService = new UserService();
    }
    
   
    // public function index()
    // {
    //     $data = $this->lowonganData();
    //     $this->render('index', $data);
    // }

    // public function lowonganData($options = [])
    // {
    //     $result = $this->lamaranService->getLowonganHistory($_SESSION['user_id'], $options);
    //     $data = [];

        
    //     foreach ($result as $row)
    //     {
    //         $lowongan['lowonganId'] = $row['lowongan_id'];
    //         $lowongan['jobTitle'] = $row['posisi'];
    //         $lowongan['jobType'] = $row['jenis_pekerjaan'];
    //         $lowongan['locationType'] = ucfirst($row['jenis_lokasi']);
    //         $createdAt = new \DateTime($row['created_at']);
    //         $lowongan['createdAt'] = $createdAt->format('M d, Y g:i A');
    //         $lowongan['status'] = $row['status'];
            
    //         $company = $this->userService->getUserById($row['company_id']);
    //         $lowongan['company'] = $company['nama'];

    //         $data[] = $lowongan;
    //     }
        
    //     return $data;
    // }

    public function applyPage()
    {
        $this->render('apply');
    }

    public function apply(Request $request)
    {
        $errors = [];
        $data = $request->getBody();

        if (!isset($data['cv']) || $data['cv'] === '') {
            $errors['cv'] = "File CV wajib dilampirkan";
        }
        
        $this->lamaranService->handleInputErrors($errors);

        $data['user_id'] = $_SESSION['user_id'];
        $data['lowongan_id'] = $this->lowonganService->getLowonganIdFromRequest();
        $this->lamaranService->createLamaran($data);
    }
}