<?php

declare(strict_types=1);

namespace App\Infrastructure\Calculator;

use App\Domain\Model\Package;
use App\Domain\Model\Product;
use App\Infrastructure\Entity\Packaging;
use Doctrine\Common\Collections\Collection;

interface BoxSizeCalculatorInterface
{
    /**
     * @param Collection<int, Product> $products
     * @param Collection<int, Packaging> $availableBoxes
     */
    public function calculate(Collection $products, Collection $availableBoxes): Package;
}
