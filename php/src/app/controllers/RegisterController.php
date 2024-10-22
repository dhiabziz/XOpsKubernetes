<?php

namespace app\controllers;

use app\core\Controller;
use app\services\UserService;

class RegisterController extends Controller
{
    private UserService $userService;

    public function __construct()
    {
        $this->viewPageDir = 'register';
        $this->userService = new UserService();
    }

    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = uniqid();
            $email = $_POST['email'];
            $phonenumber = $_POST['phonenumber'];
            $password = $_POST['password'];

            $this->userService->createUser($user_id, $email, $phonenumber, $password);
            header('Location: /login');
        }

        $this->render('register');
    }

    public function registerPage()
    {
        $this->render('register');
    }
}