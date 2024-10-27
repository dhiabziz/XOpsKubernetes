<?php

namespace app\controllers;

use app\core\Application;
use app\core\Controller;
use app\exceptions\BaseException;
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
        
        $role = $this->userService->getCurrentRole();

        if ($role === 'company') {
            $result = $this->lowonganService->getLowonganByUserId(intval($_SESSION['user_id']));
        }
        else {
            $result = $this->lowonganService->getLowongan();
        }

        $data = $this->lowonganData($result);

        $this->render('index', $data);
    }

    public function lowonganData(array $result)
    {
        $data = [];

        foreach ($result as $row)
        {
            $lowongan['lowonganId'] = $row['lowongan_id'];
            $lowongan['jobTitle'] = $row['posisi'];
            $lowongan['jobType'] = $row['jenis_pekerjaan'];
            $lowongan['locationType'] = ucfirst($row['jenis_lokasi']);
            $createdAt = new \DateTime($row['created_at']);
            $lowongan['createdAt'] = $createdAt->format('M d, Y g:i A');

            $company = $this->userService->getUserById($row['company_id']);
            $lowongan['company'] = $company['nama'];

            $data[] = $lowongan;
        }

        return $data;
    }

    public function search()
    {
        $options = Application::$app->request->getQueryParams();
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'company') {
            $options['companyId'] = $_SESSION['user_id'];
        }

        $result = $this->lowonganService->getLowongan($options);
        $data = $this->lowonganData($result);
        return $this->renderComponent('home/lowongan-card', $data);
    }
}