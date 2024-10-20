<?php

namespace app\core;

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
}