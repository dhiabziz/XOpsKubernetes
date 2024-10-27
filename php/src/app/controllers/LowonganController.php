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
use app\exceptions\ForbiddenException;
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
            'editPage' => CompanyMiddleware::class,
            'edit' => CompanyMiddleware::class
        ];
    }

    public function index()
    {   
        $data = [];

        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengakses lowongan milik perusahaan lain!");
        }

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


    public function editPage()
    {
        $data = [];
        
        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengubah lowongan milik perusahaan lain!");
        }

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
        $data['lowongan_id'] = $this->lowonganService->getLowonganIdFromRequest();

        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengakses lowongan milik perusahaan lain!");
        }

        if (!isset($data['posisi']) || $data['posisi'] === '') {
            $errors['posisi'] = "Nama pekerjaan tidak boleh kosong";
            $this->lowonganService->handleInputErrors($errors);
        }


        $this->lowonganService->updateLowongan($data);
    }

    public function delete()
    {
        $lowonganId = $this->lowonganService->getLowonganIdFromRequest();
        $lowongan = $this->lowonganService->getLowonganByLowonganId($lowonganId);
        if (empty($lowongan)) {
            throw new NotFoundException("Tidak ada lowongan dengan ID tersebut!");
        }
        else if (!isset($_SESSION['user_id']) || $lowongan['company_id'] !== $_SESSION['user_id']) {
            throw new ForbiddenException("Anda tidak boleh mengakses lowongan milik perusahaan lain!");
        }
        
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