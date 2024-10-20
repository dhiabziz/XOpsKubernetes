<?php

namespace app\exceptions;
use app\core\Application;

class BaseException extends \Exception
{
    protected int $errorCode;
    protected array $data;
    protected bool $isJSON;

    public function __construct(int $errorCode, string $message, bool $isJSON = false, array $data = [])
    {
        $this->errorCode = $errorCode;
        $this->message = $message;
        $this->data = array_merge($data, ['message' => $message]);
        $this->isJSON = $isJSON;
    }

    public function handle()
    {
        if ($this->isJSON) {
            echo Application::$app->response->jsonEncode($this->errorCode, $this->data);
            return;
        }
        $errorCode = $this->errorCode;
        $data = $this->data;
        require_once Application::$BASE_PATH . '/../app/views/layouts/_error.php';
    }
}