<?php

declare(strict_types=1);

namespace App\Infrastructure\Model\Factory;

use App\Domain\Model\Product;
use App\Domain\ValueObject\Dimension;
use App\Domain\ValueObject\Weight;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

final readonly class ProductCollectionFactory
{
    /**
     * @return Collection<int, Product>
     */
    public static function fromArray(array $array): Collection
    {
        return new ArrayCollection(array_map(self::mapProduct(...), array_values($array)));
    }

    private static function mapProduct(mixed $item): Product
    {
        if (!(is_array($item) && 4 === count($item))) {
            throw new \UnexpectedValueException("Invalid array element");
        }

        if (null !== array_find($item, static fn (mixed $value): bool => !is_numeric($value))) {
            throw new \UnexpectedValueException("Invalid data type");
        }

        return new Product(
            new Dimension($item[0]),
            new Dimension($item[1]),
            new Dimension($item[2]),
            new Weight($item[3]),
        );
    }
}
