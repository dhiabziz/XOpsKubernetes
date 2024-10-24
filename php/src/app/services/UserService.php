<?php

namespace app\services;
use app\core\Service;
use app\repositories\UserRepository;

class UserService extends Service
{
    private UserRepository $userRepository;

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

    public function getUserByEmail(string $email)
    {
        return $this->userRepository->findUserByEmail($email);
    }

    public function login(string $email, string $password, string $role): array
    {
        return $this->userRepository->login($email, $password, $role);
    }
    
    public function generateToken($user_id, $secret, $expiresIn)
    {
        return $this->userRepository->generateToken($user_id, $secret, $expiresIn);
    }

    public function decodeToken(string $token): array
    {
        return $this->userRepository->decodeToken($token);
    }
}