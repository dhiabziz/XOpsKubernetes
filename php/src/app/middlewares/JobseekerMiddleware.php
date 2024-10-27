<?php

namespace app\middlewares;
use app\core\Application;
use app\core\Middleware;
use app\exceptions\ForbiddenException;

class JobseekerMiddleware extends Middleware
{
    public function execute()
    {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'jobseeker')
        {
            throw new ForbiddenException("Forbidden: Anda bukan jobseeker");
        }
    }
}