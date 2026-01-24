<?php

declare(strict_types=1);

namespace App\Infrastructure\Calculator;

use App\Domain\Model\Package;
use App\Domain\Model\Product;
use App\Domain\ValueObject\Dimension;
use App\Infrastructure\Entity\Packaging;
use App\Infrastructure\Exception\CannotMatchPackagingException;
use Doctrine\Common\Collections\Collection;

final readonly class BoxSizeCalculator implements BoxSizeCalculatorInterface
{
    public function calculate(Collection $products, Collection $availableBoxes): Package
    {
        /** @var Package $desiredPackage */
        $desiredPackage = $products->reduce(
            static fn (?Package $package, Product $product): Package => new Package(
                new Dimension($package?->width->value + $product->width->value),
                new Dimension($package?->height->value + $product->height->value),
                new Dimension($package?->length->value + $product->length->value),
            ),
        );

        $weight = $products->reduce(
            static fn (float $weight, Product $product): float => $weight + $product->weight->value,
            0,
        );

        $availableBoxes = $availableBoxes->filter(
            static fn (Packaging $package): bool => $package->maxWeight >= $weight
                && $package->width >= $desiredPackage->width->value
                && $package->height >= $desiredPackage->height->value
                && $package->length >= $desiredPackage->length->value,
        );

        if ($availableBoxes->isEmpty()) {
            throw new CannotMatchPackagingException();
        }

        /** @var Packaging $match */
        $match = $availableBoxes->first();
        return new Package(
            new Dimension($match->width),
            new Dimension($match->height),
            new Dimension($match->length),
        );
    }
}
