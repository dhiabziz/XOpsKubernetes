<?php

namespace app\exceptions;

class NotFoundException extends BaseException {
    public function __construct(string $message = "Not found", bool $isJSON = false, $data = [])
    {
        parent::__construct(404, $message, $isJSON, $data);
    }
}