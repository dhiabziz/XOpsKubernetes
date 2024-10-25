<?php

namespace app\services;
use app\core\Service;
use app\repositories\UserRepository;
use PDOStatement;

class UserService extends Service
{
    private UserRepository $userRepository;

    public function __construct()
    {
        $this->userRepository = new UserRepository();
    }

    public function getUserData(int $user_id){
        // print_r($this->userRepository->getUserData($user_id));
        return $this->userRepository->getUserData($user_id);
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

    public function getUserByEmail(string $email)
    {
        return $this->userRepository->findUserByEmail($email);
    }

    public function login(array $credentials)
    {
        $errors = [];
        if (!$this->isValidEmail($credentials['email'])) {
            $errors['email'] = "Invalid email format";
            $this->handleInputErrors($errors);
        }

        $user = $this->getUserByEmail($credentials['email']);
        if ($user) {
            $isValidPassword = $this->verifyPassword($credentials['password'], $user['password']);
            
            if ($isValidPassword) {
                $this->setUserSession($user);
                return;
            }
        }

        $errors['auth'] = "Email atau password salah";
        $this->handleInputErrors($errors);
    }

    public function isValidEmail(string $email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return true;
        } else {
            return false;
        }
    }

    public function verifyPassword(string $inputPassword, string $userPassword)
    {
        // SEMENTARA, NANTI HARUS DIGANTI HASH
        return $inputPassword === $userPassword;
    }

    public function setUserSession($user)
    {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
    }

    public function getCompanyDetailByUserId(int $user_id)
    {
        return $this->userRepository->findCompanyDetailById($user_id);
    }

    public function getCurrentRole()
    {
        return isset($_SESSION['role']) ? $_SESSION['role'] : 'guest';
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['username']);
        unset($_SESSION['role']);
    }
}