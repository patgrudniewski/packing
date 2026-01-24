<?php

namespace App\Infrastructure\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Represents a box available in the warehouse.
 *
 * Warehouse workers pack a set of products for a given order into one of these boxes.
 */
#[ORM\Entity]
class Packaging
{
    #[ORM\Id]
    #[ORM\Column(type: Types::INTEGER)]
    #[ORM\GeneratedValue]
    public private(set) ?int $id = null;

    public function __construct(
        #[ORM\Column(type: Types::FLOAT)]
        public private(set) float $width,
        #[ORM\Column(type: Types::FLOAT)]
        public private(set) float $height,
        #[ORM\Column(type: Types::FLOAT)]
        public private(set) float $length,
        #[ORM\Column(type: Types::FLOAT)]
        public private(set) float $maxWeight,
    ) {
    }
}
