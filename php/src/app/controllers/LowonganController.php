<?php

namespace app\controllers;

use app\core\Application;
use app\core\Controller;
use app\services\LowonganService;
use app\services\UserService;
use app\services\LamaranService;
use app\exceptions\NotFoundException;


class LowonganController extends Controller
{
    private LowonganService $lowonganService;
    private UserService $userService;
    private LamaranService $lamaranService;

    public function __construct()
    {
        $this->viewPageDir = 'lowongan';
        $this->lowonganService = new LowonganService();
        $this->userService = new UserService();
        $this->lamaranService = new LamaranService();
    }

    public function index()
    {
        $data = [];

        $lowonganId = $this->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        $company = $this->userService->getUserById($lowongan['company_id']);
        $companyDetails = $this->userService->getCompanyDetailByUserId($lowongan['company_id']);

        // if ($this->userService->getCurrentRole() === 'jobseeker')
        // {
        //     $lampiran = $this->lamaranService->getLamaran(['']);
        // }

        $data['lowongan'] = $lowongan;
        $data['company'] = $company;
        $data['companyDetails'] = $companyDetails;

        
        
        return $this->render('index');
    }

    public function getLowonganIdFromRequest()
    {
        $params = Application::$app->request->getPathParams();
        $lowonganId = $params[0];
        if(!is_numeric($lowonganId) || !preg_match('/^[0-9]+$/', $lowonganId)){
            throw new NotFoundException("Tidak ditemukan lowongan dengan ID tersebut!");
        }

        return $lowonganId;
    }
}