<?php

namespace app\middlewares;
use app\core\Application;
use app\core\Middleware;
use app\exceptions\ForbiddenException;

class CompanyMiddleware extends Middleware
{
    public function execute()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'company')
        {
            throw new ForbiddenException("Forbidden: Anda bukan perusahaan");
        }
    }
}