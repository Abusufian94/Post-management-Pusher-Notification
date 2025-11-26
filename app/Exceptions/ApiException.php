<?php

namespace App\Exceptions;

use Exception;

class ApiException extends Exception
{
    protected string $error;
    protected array $details;

    public function __construct(
        string $message = 'An error occurred.',
        string $error = 'api_error',
        int $code = 400,
        array $details = [],
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code ?: 400, $previous);
        $this->error = $error;
        $this->details = $details;
    }

    public function getError(): string
    {
        return $this->error;
    }

    public function getDetails(): array
    {
        return $this->details;
    }
}
