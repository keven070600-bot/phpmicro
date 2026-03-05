<?php

declare(strict_types=1);

namespace PhpMicro\Exceptions;

/**
 * Exceção HTTP base do framework.
 * Representa erros com código de status HTTP (404, 500, etc.).
 */
class HttpException extends \RuntimeException
{
    public function __construct(
        private readonly int $statusCode,
        string $message = '',
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}
