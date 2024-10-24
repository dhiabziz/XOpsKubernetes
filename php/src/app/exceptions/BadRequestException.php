<?php

namespace app\exceptions;

class BadRequestException extends BaseException {
    public function __construct(string $message = "Bad Request", bool $isJSON = false, $data = [])
    {
        parent::__construct(400, $message, $isJSON, $data);
    }
}