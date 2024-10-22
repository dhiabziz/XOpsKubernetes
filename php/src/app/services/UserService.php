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

    public function createUser(int $user_id, string $email, string $phonenumber, string $password)
    {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        return $this->userRepository->createUser($user_id, $email, $phonenumber, $hashed_password);
    }

    public function getUserByEmailorPhone(string $email, string $phonenumber)
    {
        return $this->userRepository->findUserByEmailorPhone($email, $phonenumber);
    }
}