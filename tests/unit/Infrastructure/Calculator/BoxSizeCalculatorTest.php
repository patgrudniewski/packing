<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Calculator;

use App\Domain\Model\Package;
use App\Domain\Model\Product;
use App\Domain\ValueObject\Dimension;
use App\Domain\ValueObject\Weight;
use App\Infrastructure\Calculator\BoxSizeCalculator;
use App\Infrastructure\Entity\Packaging;
use App\Infrastructure\Exception\CannotMatchPackagingException;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Faker\Factory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BoxSizeCalculatorTest extends TestCase
{
    public static function provideProductsAndBoxesForThrowingException(): iterable
    {
        $faker = Factory::create();

        yield 'empty boxes collection' => [
            new ArrayCollection(),
            new ArrayCollection(),
        ];

        $productWeight = $faker->randomFloat(min: 10);
        $maxBoxWeight = $faker->randomFloat(min: 1, max: $productWeight - 1);

        yield 'sum of products weights is greater than greatest box max weight' => [
            new ArrayCollection(
                [
                    new Product(
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Weight($productWeight),
                    ),
                ],
            ),
            new ArrayCollection(
                [
                    new Packaging(
                        $faker->randomFloat(min: 15),
                        $faker->randomFloat(min: 15),
                        $faker->randomFloat(min: 15),
                        $maxBoxWeight,
                    ),
                ],
            ),
        ];

        $productDimension = $faker->randomFloat(min: 10);
        $boxDimension = $faker->randomFloat(min: 1, max: $productDimension - 1);

        yield 'sum of products width is greater than greatest box width' => [
            new ArrayCollection(
                [
                    new Product(
                        new Dimension($productDimension),
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Weight($faker->randomFloat(min: 1, max: 10)),
                    ),
                ],
            ),
            new ArrayCollection(
                [
                    new Packaging(
                        $boxDimension,
                        $faker->randomFloat(min: 15),
                        $faker->randomFloat(min: 15),
                        $faker->randomFloat(min: 15),
                    ),
                ],
            ),
        ];

        $productDimension = $faker->randomFloat(min: 10);
        $boxDimension = $faker->randomFloat(min: 1, max: $productDimension - 1);

        yield 'sum of products height is greater than greatest box height' => [
            new ArrayCollection(
                [
                    new Product(
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Dimension($productDimension),
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Weight($faker->randomFloat(min: 1, max: 10)),
                    ),
                ],
            ),
            new ArrayCollection(
                [
                    new Packaging(
                        $faker->randomFloat(min: 15),
                        $boxDimension,
                        $faker->randomFloat(min: 15),
                        $faker->randomFloat(min: 15),
                    ),
                ],
            ),
        ];

        $productDimension = $faker->randomFloat(min: 10);
        $boxDimension = $faker->randomFloat(min: 1, max: $productDimension - 1);

        yield 'sum of products length is greater than greatest box length' => [
            new ArrayCollection(
                [
                    new Product(
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Dimension($faker->randomFloat(min: 1, max: 10)),
                        new Dimension($productDimension),
                        new Weight($faker->randomFloat(min: 1, max: 10)),
                    ),
                ],
            ),
            new ArrayCollection(
                [
                    new Packaging(
                        $faker->randomFloat(min: 15),
                        $faker->randomFloat(min: 15),
                        $boxDimension,
                        $faker->randomFloat(min: 15),
                    ),
                ],
            ),
        ];
    }

    public static function provideProductsAndBoxesWithMatchingPackage(): iterable
    {
        $faker = Factory::create();

        $width = $faker->randomFloat(min: 10);
        $height = $faker->randomFloat(min: 10);
        $length = $faker->randomFloat(min: 10);
        $maxWeight = $faker->randomFloat(min: 10);

        yield [
            new ArrayCollection(
                [
                    new Product(
                        new Dimension($faker->randomFloat(min: 1, max: $width - 1)),
                        new Dimension($faker->randomFloat(min: 1, max: $height - 1)),
                        new Dimension($faker->randomFloat(min: 1, max: $length - 1)),
                        new Weight($faker->randomFloat(min: 1, max: $maxWeight - 1)),
                    ),
                ],
            ),
            new ArrayCollection(
                [
                    new Packaging($width, $height, $length, $maxWeight),
                ],
            ),
            new Package(
                new Dimension($width),
                new Dimension($height),
                new Dimension($length),
            ),
        ];
    }

    #[Test, DataProvider('provideProductsAndBoxesForThrowingException')]
    public function calculateThrowsExceptionWhenNotPossibleToFindMatchingBox(
        Collection $givenProducts,
        Collection $givenAvailableBoxes,
    ): void {
        $calculator = new BoxSizeCalculator();

        $this->expectException(CannotMatchPackagingException::class);

        $calculator->calculate($givenProducts, $givenAvailableBoxes);
    }

    #[Test, DataProvider('provideProductsAndBoxesWithMatchingPackage')]
    public function calculateReturnsMatchingPackage(
        Collection $givenProducts,
        Collection $givenAvailableBoxes,
        Package $expectedPackage,
    ): void {
        $calculator = new BoxSizeCalculator();

        self::assertEquals($expectedPackage, $calculator->calculate($givenProducts, $givenAvailableBoxes));
    }
}
