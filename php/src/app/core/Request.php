<?php

namespace app\core;

class Request
{
    public array $params = [];

    public function getPath(): string
    {
        $path = $_SERVER['REQUEST_URI'] ?? '/';
        if ($path !== '/'){
            $path = rtrim($path, '/');
        }
        $position = strpos($path, '?');
        if ($position === false) {
            return $path;
        }
        return substr($path, 0, $position);
    }

    public function getMethod(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getQueryParams()
    {
        $params = [];
        if ($this->getMethod() === 'GET') {
            foreach ($_GET as $key => $value) {
                $params[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }
        return $params;
    }

    public function getPathParams()
    {
        return $this->params;
    }

    public function setPathParams(array $params)
    {
        $this->params = $params;
    }

    public function getBody(): array
    {
        $body = [];
        $method = $this->getMethod();
        
        if ($method === 'POST') {
            foreach ($_POST as $key => $value) {
                $body[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }
        elseif ($method === 'PUT' || $method === 'DELETE' || $method === 'PATCH') {
            $input = file_get_contents('php://input');
            parse_str($input, $body);
            foreach ($body as $key => $value) {
                $body[$key] = filter_var($value, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }

        return $body;
    }
}