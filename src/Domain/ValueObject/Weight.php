<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

final readonly class Weight
{
    public function __construct(
        public float $value,
    ) {
        if ($value <= 0) {
            throw new \InvalidArgumentException('Weight cannot be lower than or equal to 0');
        }
    }
}
