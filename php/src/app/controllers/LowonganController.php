<?php

namespace app\controllers;

use app\core\Application;
use app\core\Controller;
use app\core\Request;
use app\exceptions\BaseException;
use app\services\LowonganService;
use app\services\UserService;
use app\services\LamaranService;
use app\exceptions\NotFoundException;
use app\middlewares\CompanyMiddleware;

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
        $this->middlewares = [
            'editPage' => CompanyMiddleware::class
        ];
    }

    public function index()
    {   
        $data = [];

        $lowonganId = $this->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        $company = $this->userService->getUserById($lowongan['company_id']);
        $companyDetails = $this->userService->getCompanyDetailByUserId($lowongan['company_id']);

        $data['lowongan'] = $lowongan;
        $createdAt = new \DateTime($lowongan['created_at']);
        $updatedAt = new \DateTime($lowongan['updated_at']);
        $data['lowongan']['created_at'] = $createdAt->format('M d, Y g:i A');
        $data['lowongan']['updated_at'] = $updatedAt->format('M d, Y g:i A');

        $data['company'] = $company;
        $data['companyDetails'] = $companyDetails;

        if ($this->userService->getCurrentRole() === 'jobseeker') {
            $userId = $_SESSION['user_id'];
            $lamaran = $this->lamaranService->getLamaran(['lowongan_id' => $lowonganId, 'user_id' => $userId]);
            if (!empty($lamaran)) {
                $data['lamaran'] = $lamaran[0];
            }
        }
        elseif ($this->userService->getCurrentRole() === 'company') {
            $userId = $_SESSION['user_id'];
            $lamaran = $this->lamaranService->getLamaranByLowonganId($lowonganId);
            if (!empty($lamaran)) {
                $data['lamaran'] = $lamaran;
            }
        }

        return $this->render('index', $data);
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

    public function editPage()
    {
        $data = [];
        
        $lowonganId = $this->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        $data['lowongan'] = $lowongan;

        $this->render('edit', $data);
    }

    public function createPage()
    {
        $this->render('edit');
    }

    public function edit(Request $request)
    {
        $data = $request->getBody();
        if (!isset($data['posisi']) || $data['posisi'] === '') {
            $errors['posisi'] = "Nama pekerjaan tidak boleh kosong";
            $this->lowonganService->handleInputErrors($errors);
        }

        $data['lowongan_id'] = $this->getLowonganIdFromRequest();

        $this->lowonganService->updateLowongan($data);
    }

    public function delete()
    {
        $lowonganId = $this->getLowonganIdFromRequest();
        
        $this->lowonganService->deleteLowongan($lowonganId);
    }

    public function create(Request $request)
    {
        $data = $request->getBody();
        if (!isset($data['posisi']) || $data['posisi'] === '') {
            $errors['posisi'] = "Nama pekerjaan tidak boleh kosong";
            $this->lowonganService->handleInputErrors($errors);
        }
        
        $data['company_id'] = $_SESSION['user_id'];
        $this->lowonganService->createLowongan($data);
    }
}