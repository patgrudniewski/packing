<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\ValueObject;

use App\Domain\ValueObject\Weight;
use Faker\Factory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class WeightTest extends TestCase
{
    public static function provideNegativeValueOrZero(): iterable
    {
        $faker = Factory::create();

        yield [$faker->randomFloat(min: -999, max: 0)];

        yield [0];
    }

    #[Test, DataProvider('provideNegativeValueOrZero')]
    public function throwsInvalidArgumentExceptionWhenValueIsLowerThanOrEqualToZero(
        float $value,
    ): void {
        $this->expectException(\InvalidArgumentException::class);

        new Weight($value);
    }
}
