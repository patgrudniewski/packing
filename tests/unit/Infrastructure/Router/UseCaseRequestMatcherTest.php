<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Router;

use App\Application\UseCase\CalculateSmallestPossiblePackageUseCaseInterface;
use App\Infrastructure\Exception\BadRequestException;
use App\Infrastructure\Router\UseCaseRequestMatcher;
use Faker\Factory;
use GuzzleHttp\Psr7\Request;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

final class UseCaseRequestMatcherTest extends TestCase
{
    public static function provideRequestForExceptionThrow(): iterable
    {
        $faker = Factory::create();

        yield 'invalid request method' => [
            new Request(
                'GET',
                '/pack',
                ['Content-Type' => 'application/json'],
                self::generateRandomValidBody(),
            ),
            BadRequestException::class,
            404,
        ];

        yield 'invalid request uri' => [
            new Request(
                'POST',
                "/{$faker->slug()}",
                ['Content-Type' => 'application/json'],
                self::generateRandomValidBody(),
            ),
            BadRequestException::class,
            404,
        ];

        yield 'invalid content type' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'text/plain'],
                self::generateRandomValidBody(),
            ),
            BadRequestException::class,
            400,
        ];

        yield 'invalid json syntax' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[',
            ),
            BadRequestException::class,
            400,
        ];

        yield 'valid json, but not an array' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                'null',
            ),
            BadRequestException::class,
            400,
        ];

        yield 'invalid array element' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[]]',
            ),
            \UnexpectedValueException::class,
            0,
        ];

        yield 'invalid width type' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[["foo", 1, 2, 3]]',
            ),
            \UnexpectedValueException::class,
            0,
        ];

        yield 'invalid height type' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[1, "foo", 2, 3]]',
            ),
            \UnexpectedValueException::class,
            0,
        ];

        yield 'invalid length type' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[1, 2, "foo", 3]]',
            ),
            \UnexpectedValueException::class,
            0,
        ];

        yield 'invalid weight type' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[1, 2, 3, "foo"]]',
            ),
            \UnexpectedValueException::class,
            0,
        ];

        yield 'negative width' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[-1, 1, 2, 3]]',
            ),
            \InvalidArgumentException::class,
            0,
        ];

        yield 'negative height' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[1, -2, 2, 3]]',
            ),
            \InvalidArgumentException::class,
            0,
        ];

        yield 'negative length' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[1, 2, -3, 3]]',
            ),
            \InvalidArgumentException::class,
            0,
        ];

        yield 'negative weight' => [
            new Request(
                'POST',
                '/pack',
                ['Content-Type' => 'application/json'],
                '[[1, 2, 3, -4]]',
            ),
            \InvalidArgumentException::class,
            0,
        ];
    }

    private static function generateRandomValidBody(): string
    {
        $faker = Factory::create();

        return json_encode(
            [
                $faker->randomFloat(min: 1),
                $faker->randomFloat(min: 1),
                $faker->randomFloat(min: 1),
                $faker->randomFloat(min: 1),
            ],
        );
    }

    #[Test, DataProvider('provideRequestForExceptionThrow')]
    public function matchThrowsExceptionWhenInvalidRequestProvided(
        RequestInterface $givenRequest,
        string $expectedExceptionClass,
        int $expectedExceptionCode,
    ): void {
        $this->expectException($expectedExceptionClass);
        $this->expectExceptionCode($expectedExceptionCode);

        $matcher = new UseCaseRequestMatcher(
            $this->createStub(CalculateSmallestPossiblePackageUseCaseInterface::class),
        );

        $matcher->match($givenRequest);
    }
}
