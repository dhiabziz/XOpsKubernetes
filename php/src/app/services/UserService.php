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
}