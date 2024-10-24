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

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Method Not Allowed
            echo json_encode(['status' => 405, 'message' => 'Invalid request method']);
            return;
        }

        $email = $_POST['email'] ?? '';
        $phonenumber = $_POST['phonenumber'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) && empty($phonenumber)) {
            echo json_encode(['status' => 400, 'message' => 'Email or phone number required']);
            return;
        }

        try {
            $response = $this->userService->login($email, $phonenumber, $password);

            if ($response['status'] === 400) {
                echo json_encode($response);
                return;
            }

            echo json_encode(['status' => 200, 'message' => 'Login successful']);
        } catch (\Exception $e) {
            echo json_encode(['status' => 500, 'message' => 'Server error: ' . $e->getMessage()]);
        }
    }

    public function logout()
    {
        // Clear cookies
        setcookie('token', '', time() - 3600, "/", "", true, true);
        setcookie('refreshToken', '', time() - 3600, "/", "", true, true);

        // Redirect to login page
        header('Location: /login');
        exit();
    }

    public function validateToken()
    {
        if (!isset($_COOKIE['token'])) {
            echo json_encode(['status' => 401, 'message' => 'Unauthorized: No token provided']);
            return;
        }

        try {
            $decodedToken = $this->userService->decodeToken($_COOKIE['token']);
            echo json_encode(['status' => 200, 'data' => $decodedToken]);
        } catch (\Exception $e) {
            echo json_encode(['status' => 401, 'message' => $e->getMessage()]);
        }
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
}
