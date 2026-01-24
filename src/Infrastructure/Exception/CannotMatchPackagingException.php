<?php

declare(strict_types=1);

namespace App\Infrastructure\Exception;

final class CannotMatchPackagingException extends \Exception
{
    public function __construct(?\Throwable $previous = null)
    {
        parent::__construct("Cannot find matching box", previous: $previous);
    }
}
