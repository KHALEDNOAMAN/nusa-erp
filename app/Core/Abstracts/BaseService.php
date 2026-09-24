<?php

namespace App\Core\Abstracts;

abstract class BaseService
{
    /**
     * Format a successful response array.
     */
    protected function success(mixed $data = null, string $message = 'Success'): array
    {
        return [
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ];
    }

    /**
     * Format a failure response array.
     */
    protected function failure(string $message = 'An error occurred', mixed $errors = null): array
    {
        return [
            'success' => false,
            'message' => $message,
            'errors'  => $errors,
        ];
    }
}
