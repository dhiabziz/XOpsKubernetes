<?php

namespace app\controllers;

use app\core\Controller;
use app\services\UserService;

class AuthController extends Controller
{
    private UserService $userService;

    public function __construct()
    {
        $this->viewPageDir = 'auth';
        $this->userService = new UserService();
    }

    public function loginPage()
    {
        $this->render('login');
    }
}