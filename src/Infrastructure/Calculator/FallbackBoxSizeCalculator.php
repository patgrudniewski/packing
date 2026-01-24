<?php

declare(strict_types=1);

namespace App\Infrastructure\Calculator;

use App\Domain\Model\Package;
use Doctrine\Common\Collections\Collection;

final readonly class FallbackBoxSizeCalculator implements BoxSizeCalculatorInterface
{
    public function __construct(
        private BoxSizeCalculatorInterface $primaryCalculator,
        private BoxSizeCalculatorInterface $spareCalculator,
    ) {
    }

    public function calculate(Collection $products, Collection $availableBoxes): Package
    {
        try {
            return $this->primaryCalculator->calculate($products, $availableBoxes);
        } catch (\Throwable) {
            return $this->spareCalculator->calculate($products, $availableBoxes);
        }
    }
}
