<?php

namespace app\controllers;
use app\core\Controller;
use app\services\LowonganService;
use app\services\UserService;

class HomeController extends Controller
{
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
        $hasLoggedIn = !empty($_SESSION['username']);
        $role = $hasLoggedIn ? $_SESSION['role'] : 'guest';
        
        if ($role === 'company') {
            $this->indexCompany();
            return;
        }

        $result = $this->lowonganService->getAllLowongan();
        $data = [];

        foreach ($result as $row)
        {
            $lowongan['jobTitle'] = $row['posisi'];
            $lowongan['locationType'] = ucfirst($row['jenis_lokasi']);
            $createdAt = new \DateTime($row['created_at']);
            $lowongan['createdAt'] = $createdAt->format('M d, Y g:i A');

            $company = $this->userService->getUserById($row['company_id']);
            $lowongan['company'] = $company['nama'];

            $data[] = $lowongan;
        }

        $this->render('index', $data);
    }

    public function indexCompany()
    {
        echo 'indexCompany';
    }
}