<?php

namespace App\Exceptions;

use Exception;

class BaseException extends Exception
{
    public function __construct(string $message = 'Internal Server Error', mixed $code = 500)
    {
        $status_code = (is_int($code) && $code >= 100 && $code < 600) ? $code : 500;

        parent::__construct($message, $status_code);
    }
}
