<?php

namespace app\controllers;

use app\core\Application;
use app\core\Controller;
use app\services\LowonganService;
use app\services\UserService;

class ProfileController extends Controller
{
    private LowonganService $lowonganService;
    private UserService $userService;

    public function __construct()
    {
        $this->viewPageDir = 'profile';
        $this->lowonganService = new LowonganService();
        $this->userService = new UserService();
    }

    public function index()
    {
        $hasLoggedIn = !empty($_SESSION['username']);
        $role = $hasLoggedIn ? $_SESSION['role'] : 'guest';
        
        $role = $this->userService->getCurrentRole();

        $data = [];
        $data = $this->profileData();

        
        $this->render('index', $data);
    }

    public function profileData()
    {
        $data = [];
        $data = $this->userService->getUserData($_SESSION['user_id']);
        
        return $data;
    }

    public function search()
    {
        $options = Application::$app->request->getQueryParams();
        $result = $this->lowonganService->getLowongan($options);
        $data = $this->lowonganData($result);
        return $this->renderComponent('home/lowongan-card', $data);
    }
}