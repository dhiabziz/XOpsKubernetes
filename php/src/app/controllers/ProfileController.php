<?php

namespace app\controllers;
use app\core\Application;
use app\core\Controller;
use app\exceptions\BaseException;
use app\services\UserService;
use app\core\Request;

class ProfileController extends Controller {

    private UserService $userService;

    public function __construct()
    {
        $this->viewPageDir = 'profile';
        $this->userService = new UserService();
    }

    public function index()
    {
        $user = $this->userService->getUserById($_SESSION['user_id']);
        $companyDetails = $this->userService->getCompanyDetailByUserId($_SESSION['user_id']);
        $user['lokasi'] = $companyDetails['lokasi'];
        $user['about'] = $companyDetails['about'];

        $this->render('index', $user);
    }

    public function edit(Request $request)
    {
        $data = $request->getBody();
        if (!isset($data['username']) || $data['username'] === '') {
            $errors['username'] = "Nama perusahaan tidak boleh kosong";
        }
        if (!isset($data['location']) || $data['location'] === '') {
            $errors['location'] = "Lokasi tidak boleh kosong";
        }

        $this->userService->handleInputErrors($errors);

        $data['user_id'] = $_SESSION['user_id'];
        $this->userService->editUser($data);
    }
}