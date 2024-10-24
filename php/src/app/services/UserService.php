<?php

namespace app\services;
use app\core\Service;
use app\repositories\UserRepository;
use PDOStatement;

class UserService extends Service
{
    private UserRepository $userRepository;
    private $jwtSecret;
    private $tokenExpiration;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }


    public function getUserById(int $user_id)
    {
        return $this->userRepository->findUserById($user_id);
    }

    public function createUser(int $user_id, string $email, string $password, string $role)
    {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        return $this->userRepository->createUser($user_id, $email, $hashed_password, $role);
    }

    public function login(array $credentials): array
    {
        $errors = [];

        // Validate email format
        if (!$this->isValidEmail($credentials['email'])) {
            $errors['email'] = "Invalid email format";
            $this->handleInputErrors($errors);
        }

        // Fetch user by email
        $user = $this->getUserByEmail($credentials['email']);

        if ($user && $this->verifyPassword($credentials['password'], $user['password'])) {
            // Set session variables
            $this->setUserSession($user);

            // Generate JWT token
            $token = $this->generateToken($user['user_id'], $this->jwtSecret, $this->tokenExpiration);

            return [
                'status' => 'success',
                'token' => $token,
                'user' => $user
            ];
        }

        $errors['auth'] = "Email or password is incorrect";
        $this->handleInputErrors($errors);
    }

    private function isValidEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    private function verifyPassword(string $inputPassword, string $userPassword): bool
    {
        // Replace with password hashing in production
        return $inputPassword === $userPassword;
    }

    private function setUserSession(array $user): void
    {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
    }

    private function getUserByEmail(string $email): ?array
    {
        return $this->userRepository->findUserByEmail($email);
    }

    public function generateToken($user_id, $secret, $expiresIn): string
    {
        return $this->userRepository->generateToken($user_id, $secret, $expiresIn);
    }

    public function decodeToken(string $token): array
    {
        return $this->userRepository->decodeToken($token);
    }

    public function getCurrentRole(): string
    {
        return $_SESSION['role'] ?? 'guest';
    }

    public function getCompanyDetailByUserId(int $user_id): ?array
    {
        return $this->userRepository->findCompanyDetailById($user_id);
    }

    private function handleInputErrors(array $errors): void
    {
        // Handle error logic (e.g., throwing exceptions, logging, etc.)
        throw new \Exception(json_encode($errors));
    }
}