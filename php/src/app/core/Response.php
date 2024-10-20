<?php

namespace app\core;

class Response
{
    public function setStatusCode(int $code)
    {
        http_response_code($code);
    }

    public function setHeader(string $key, string $value)
    {
        header("$key: $value");
    }

    public function jsonEncode($statusCode, $data) {
        $this->setStatusCode($statusCode);
        header('Content-Type: application/json');
        return json_encode($data);
    }

    public function redirect(string $url)
    {
        header("Location: $url");
        exit;
    }
}