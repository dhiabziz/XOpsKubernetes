<?php

namespace app\middlewares;
use app\core\Application;
use app\core\Middleware;

class AuthMiddleware extends Middleware
{
    public function execute()
    {
        if (!isset($_SESSION['user_id']))
        {
            echo Application::$app->response->redirect('/login');
        }
    }
}