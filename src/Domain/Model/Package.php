<?php

declare(strict_types=1);

namespace App\Domain\Model;

use App\Domain\ValueObject\Dimension;

final readonly class Package implements \JsonSerializable
{
    public function __construct(
        public Dimension $width,
        public Dimension $height,
        public Dimension $length,
    ) {
    }

    public function jsonSerialize(): array
    {
        return [
            $this->width->value,
            $this->height->value,
            $this->length->value,
        ];
    }
}
