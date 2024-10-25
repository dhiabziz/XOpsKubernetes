<?php

namespace app\controllers;

use app\core\Application;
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

    public function login()
    {
        $credentials = Application::$app->request->getBody();
        $this->userService->login($credentials);
        echo Application::$app->response->jsonEncode(200, []);
    }

    public function registerPage()
    {
        $this->render('register');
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

    public function logout() {
        $this->userService->logout();
        Application::$app->response->redirect('/login');
        exit;
    }
}