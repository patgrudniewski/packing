<?php

declare(strict_types=1);

namespace App\Infrastructure\Exception;

final class BadRequestException extends \UnexpectedValueException
{
    public function __construct(string $message, int $code = 400, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
