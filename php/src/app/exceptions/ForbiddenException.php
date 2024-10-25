<?php

namespace app\exceptions;

class ForbiddenException extends BaseException {
    public function __construct(string $message = "Forbidden Request", bool $isJSON = false, $data = [])
    {
        parent::__construct(403, $message, $isJSON, $data);
    }
}