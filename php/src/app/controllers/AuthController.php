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
        // Ensure the request method is POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405); // Method Not Allowed
            echo json_encode(['status' => 405, 'message' => 'Invalid request method']);
            return;
        }

        // Retrieve credentials from the request body
        $credentials = Application::$app->request->getBody();
        $email = $credentials['email'] ?? '';
        $password = $credentials['password'] ?? '';
        $role = $credentials['role'] ?? '';

        // Validate input
        if (empty($email)) {
            echo json_encode(['status' => 400, 'message' => 'Email required']);
            return;
        }

        try {
            // Call the user service to perform login
            $response = $this->userService->login($credentials);

            // Handle unsuccessful login attempt
            if ($response['status'] !== 'success') {
                http_response_code(400); // Bad Request
                echo json_encode(['status' => 400, 'message' => 'Invalid email or password']);
                return;
            }

            // On success, return a success message with optional token
            http_response_code(200); // OK
            echo json_encode([
                'status' => 200,
                'message' => 'Login successful',
                'token' => $response['token'] ?? null,
                'user' => $response['user']
            ]);
        } catch (\Exception $e) {
            // Handle server errors
            http_response_code(500); // Internal Server Error
            echo json_encode([
                'status' => 500,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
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
            $password = $_POST['password'];
            $role = $_POST['role'];

            $this->userService->createUser($user_id, $email, $password, $role);
            
            $credentials = [
                'email' => $email,
                'password' => $password,
                'role' => $role
            ];

            // Perform login with the provided credentials
            $this->userService->login($credentials);

            // Redirect the user after login
            header('Location: /');
            exit();  // Ensure script stops after redirection
            }

        $this->render('register');
    }
}
