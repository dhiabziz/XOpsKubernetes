<?php

namespace app\services;

use app\core\Application;
use app\core\Service;
use app\repositories\UserRepository;
use app\exceptions\BaseException;
use PDOStatement;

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

    public function createUser()
    {
        $data = [
            'nama' => $_SESSION['nama'],
            'email' => $_SESSION['email'],
            'password' => $_SESSION['password'],
            'role' => $_SESSION['role']
        ];

        if ($_SESSION['role'] === 'company')
        {
            $data['lokasi'] = $_SESSION['lokasi'];
            $data['about'] = $_SESSION['about'];
        }

        return $this->userRepository->createUser($data);        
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

    public function register(array $data)
    {
        $errors = [];
        $isDataComplete = false;
        
        switch ($data['step']) {        
            case 0:
                $_SESSION['role'] = $data['role'];
                
                if ($data['role'] === 'jobseeker') {
                    unset($_SESSION['lokasi']);
                    unset($_SESSION['about']);
                }

                break;
                
            case 1:
                if (empty($data['username'])) {
                    $errors['username'] = 'Nama tidak boleh kosong';
                }
                if (empty($data['email'])) {
                    $errors['email'] = 'Email tidak boleh kosong';
                }
                else if (!$this->isValidEmail($data['email'])) {
                    $errors['email'] = 'Format email tidak valid';
                }
                else if (!$this->isEmailAvailable($data['email'])) {
                    $errors['email'] = 'Email tersebut telah dipakai oleh akun lain';
                }
                
                $this->handleInputErrors($errors);
                
                $_SESSION['nama'] = $data['username'];
                $_SESSION['email'] = $data['email'];
                
                break;
                
            case 2:
                if (empty($data['password'])) {
                    $errors['password'] = 'Kata sandi tidak boleh kosong';
                }
                else if (strlen($data['password']) < 6) {
                    $errors['password'] = 'Kata sandi harus memiliki setidaknya 6 karakter';
                }
                if ($data['password'] !== $data['confirm-password']) {
                    $errors['confirm-password'] = 'Kata sandi tidak cocok';
                }
                
                $this->handleInputErrors($errors);
                
                $_SESSION['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
                if ($_SESSION['role'] === 'jobseeker') {
                    $isDataComplete = true;
                }

                break;
            
            case 3:
                if (empty($data['location'])) {
                    $errors['password'] = 'Lokasi tidak boleh kosong';
                }

                $this->handleInputErrors($errors);

                $_SESSION['lokasi'] = $data['location'];
                $_SESSION['about'] = $data['about'];
                $isDataComplete = true;

                break;
        }
        
        if (!$isDataComplete) {
            return;
        }

        $newUser = $this->createUser();
        
        unset($_SESSION['nama']);
        unset($_SESSION['email']);
        unset($_SESSION['password']);
        unset($_SESSION['role']);
        unset($_SESSION['lokasi']);
        unset($_SESSION['about']);
        
        $this->setUserSession($newUser);
    }

    public function isEmailAvailable(string $email)
    {
        $result = $this->userRepository->findUserByEmail($email);
        return empty($result);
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
        return password_verify($inputPassword, $userPassword);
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

    public function editUser(array $data)
    {
        $this->userRepository->updateUser($data);
    }
}