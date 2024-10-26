<?php

namespace app\controllers;

use app\core\Application;
use app\core\Controller;
use app\exceptions\BaseException;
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
        $data = Application::$app->request->getBody();
        $this->userService->register($data);
        echo Application::$app->response->jsonEncode(200, []);
    }

    public function logout() {
        $this->userService->logout();
        Application::$app->response->redirect('/login');
        exit;
    }
}