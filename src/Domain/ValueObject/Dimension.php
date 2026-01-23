<?php

declare(strict_types=1);

namespace App\Domain\ValueObject;

final readonly class Dimension
{
    public function __construct(
        public float $value,
    ) {
        if ($value <= 0) {
            throw new \InvalidArgumentException('Dimension cannot be lower than or equal to 0');
        }
    }
}
