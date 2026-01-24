<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Calculator;

use App\Domain\Model\Package;
use App\Domain\ValueObject\Dimension;
use App\Infrastructure\Calculator\BoxSizeCalculatorInterface;
use App\Infrastructure\Calculator\FallbackBoxSizeCalculator;
use Doctrine\Common\Collections\ArrayCollection;
use Faker\Factory;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class FallbackBoxSizeCalculatorTest extends TestCase
{
    #[Test]
    public function calculateReturnsResultOfPrimaryCalculator(): void
    {
        $package = self::buildPackage();

        $primary = $this->createStub(BoxSizeCalculatorInterface::class);
        $primary->method('calculate')->willReturn($package);

        $calculator = new FallbackBoxSizeCalculator(
            $primary,
            $this->createStub(BoxSizeCalculatorInterface::class),
        );

        self::assertSame(
            $package,
            $calculator->calculate(new ArrayCollection(), new ArrayCollection()),
        );
    }

    #[Test]
    public function calculateReturnsResultOfSpareCalculatorWhenPrimaryThrowsException(): void
    {
        $package = self::buildPackage();

        $primary = $this->createStub(BoxSizeCalculatorInterface::class);
        $primary->method('calculate')->willThrowException(new \Exception());

        $secondary = $this->createStub(BoxSizeCalculatorInterface::class);
        $secondary->method('calculate')->willReturn($package);

        $calculator = new FallbackBoxSizeCalculator($primary, $secondary);

        self::assertSame(
            $package,
            $calculator->calculate(new ArrayCollection(), new ArrayCollection()),
        );
    }

    private static function buildPackage(): Package
    {
        $faker = Factory::create();

        return new Package(
            new Dimension($faker->randomFloat(min: 1)),
            new Dimension($faker->randomFloat(min: 1)),
            new Dimension($faker->randomFloat(min: 1)),
        );
    }
}
