<?php

namespace app\core;

use app\exceptions\BadRequestException;

class Service
{
    public function checkRequiredFields(array $data, array $fields)
    {
        $emptyFields = [];
        foreach ($fields as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                $emptyFields[] = $field;
            }
        }
        return $emptyFields;
    }

    public function handleInputErrors(array $errors)
    {
        if (!empty($errors))
        {
            throw new BadRequestException("Invalid Input", true, ['error' => $errors]);
        }
    }
}