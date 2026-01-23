<?php

declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\ValueObject\Dimension;
use App\Domain\ValueObject\Weight;

final readonly class Product
{
    public function __construct(
        public Dimension $width,
        public Dimension $height,
        public Dimension $length,
        public Weight $weight,
    ) {
    }
}
