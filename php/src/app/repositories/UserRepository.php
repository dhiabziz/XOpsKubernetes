<?php

namespace app\repositories;
use app\core\Repository;

class UserRepository extends Repository
{
    private $jwtSecret = 'e2197e5e788ee9ee2e84fc1c19c6d43e4cee4af616fa2779183122e408646207';
    private $refreshTokenSecret = '3c134a9f856f4e0ad9b59ca9ab6e1fc0e00ed092b7e64767491fe77b1f69394c';
    private $jwtExpiresIn = 3600; // 1 hour
    private $refreshTokenExpiresIn = 86400; // 1 day

    public function findUserById(int $user_id)
    {
        $sqlQuery = "
            SELECT * 
            FROM user
            WHERE user_id = :user_id;
        ";
        $params = [
            'user_id' => $user_id
        ];

        return $this->findOne($sqlQuery, $params);
    }

    public function createUser(int $user_id, string $email, string $password, string $role)
    {
        $sqlQuery = "
            INSERT INTO user (user_id, email, phonenumber, password, role)
            VALUES (:user_id, :email, :phonenumber, :password, :role);
        ";
        $params = [
            'user_id' => $user_id,
            'email' => $email,
            'password' => $password,
            'role' => $role
        ];

        return $this->execute($sqlQuery, $params);
    }

    public function findUserByEmail(string $email)
    {
        $sqlQuery = "
            SELECT *
            FROM user
            WHERE email = :email
        ";
        $params = [
            'email' => $email
        ];

        $result = $this->findOne($sqlQuery, $params);
        return is_array($result) ? $result : null;
    }

    public function login (string $email, string $password, string $role): array
    {
        try{
            $user = $this->findUserByEmail($email);
            if ($user === null) {
                return ['status'=> 400, 'message'=> 'Email or phone number not found'];
            }
            if (!password_verify($password, $user['password'])) {
                return ['status'=> 400, 'message'=> 'Invalid password'];
            }

            $accessToken = $this->generateToken($user['user_id'], $this->jwtSecret, $this->jwtExpiresIn);
            $refreshToken = $this->generateToken($user['user_id'], $this->refreshTokenSecret, $this->refreshTokenExpiresIn);
            
            $this->setTokenCookies($accessToken, $refreshToken);

            if ($user['role'] === 'jobseeker') {
                header('Location: /jobseeker-home');
            } else if ($user['company'] === 'company') {
                header('Location: /company-home');
            } 
            return ['status'=> 200,'message'=> 'Login successful', 'access_token'=> $accessToken,'refresh_token'=> $refreshToken];
        } catch (\Exception $e) {
            return ['status'=> 500, 'message'=> $e->getMessage()];
        }
    }

    public function logout(): array
    {
        try {
            $this->setTokenCookies('', '');
            header('Location: /home');
            exit();
        } catch (\Exception $e) {
            return ['status'=> 500, 'message'=> $e->getMessage()];
        }
    }
    public function generateToken($user_id, $secret, $expiresIn)
    {
        $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT'] );
        $payload = json_encode([
            'id' => $user_id,
            'iat' => time(),
            'exp' => time() + $expiresIn
        ]);

        // Encode Header and Payload
        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode($payload);

        // Create Signature
        $signature = hash_hmac('sha256', "$base64UrlHeader.$base64UrlPayload", $this->jwtSecret, true);
        $base64UrlSignature = $this->base64UrlEncode($signature);

        // Return the full JWT
        return "$base64UrlHeader.$base64UrlPayload.$base64UrlSignature";
    }
    // Decode and Verify JWT Token
    public function decodeToken(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new \Exception('Invalid token structure');
        }

        [$header, $payload, $signature] = $parts;

        // Verify the signature
        $validSignature = hash_hmac('sha256', "$header.$payload", $this->jwtSecret, true);
        if ($this->base64UrlEncode($validSignature) !== $signature) {
            throw new \Exception('Invalid token signature');
        }

        // Decode the payload and return it as an array
        $decodedPayload = json_decode($this->base64UrlDecode($payload), true);

        // Check if the token has expired
        if ($decodedPayload['exp'] < time()) {
            throw new \Exception('Token has expired');
        }

        return $decodedPayload;
    }

    // Helper function to set cookies
    private function setTokenCookies(string $accessToken, string $refreshToken): void
    {
        setcookie('token', $accessToken, time() + $this->jwtExpiresIn, "/", "", true, true);
        setcookie('refreshToken', $refreshToken, time() + $this->refreshTokenExpiresIn, "/", "", true, true);
    }

    // Helper function to Base64 URL encode
    private function base64UrlEncode(string $data): string
    {
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($data));
    }

    // Helper function to Base64 URL decode
    private function base64UrlDecode(string $data): string
    {
        $base64 = str_replace(['-', '_'], ['+', '/'], $data);
        return base64_decode($base64);
    }

    public function findCompanyDetailById(int $user_id)
    {
        $sqlQuery = "
            SELECT * 
            FROM companydetail
            WHERE user_id = :user_id;
        ";
        $params = [
            'user_id' => $user_id
        ];

        return $this->findOne($sqlQuery, $params);
    }
}