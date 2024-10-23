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

    public function getCompanyDetailByUserId(int $user_id)
    {
        return $this->userRepository->findCompanyDetailById($user_id);
    }

    public function getCurrentRole()
    {
        return isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
    }
}