<?php

declare(strict_types=1);

namespace Tests\Unit\Infrastructure\Calculator;

use App\Domain\Model\Package;
use App\Domain\ValueObject\Dimension;
use App\Infrastructure\Calculator\BinPackingBoxSizeCalculator;
use Doctrine\Common\Collections\ArrayCollection;
use Faker\Factory;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;

final class BinPackingBoxSizeCalculatorTest extends TestCase
{
    public static function provideResponsePayloadToThrowException(): iterable
    {
        $faker = Factory::create();

        yield 'missing response key' => [[]];
        yield 'missing bins_packed key' => [['response' => []]];
        yield 'empty bins_packed' => [['response' => ['bins_packed' => []]]];
        yield 'missing bin_data key' => [['response' => ['bins_packed' => [[]]]]];
        yield 'missing w key in bins_packed' => [
            [
                'response' => [
                    'bins_packed' => [
                        [
                            'bin_data' => [
                                'h' => $faker->randomFloat(min: 1),
                                'd' => $faker->randomFloat(min: 1),
                            ],
                        ],
                    ],
                ],
            ],
        ];
        yield 'missing h key in bins_packed' => [
            [
                'response' => [
                    'bins_packed' => [
                        [
                            'bin_data' => [
                                'w' => $faker->randomFloat(min: 1),
                                'd' => $faker->randomFloat(min: 1),
                            ],
                        ],
                    ],
                ],
            ],
        ];
        yield 'missing d key in bins_packed' => [
            [
                'response' => [
                    'bins_packed' => [
                        [
                            'bin_data' => [
                                'w' => $faker->randomFloat(min: 1),
                                'h' => $faker->randomFloat(min: 1),
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    public static function provideResponsePayloadWithMatchingPackage(): iterable
    {
        $faker = Factory::create();

        $width = $faker->randomFloat(min: 1);
        $height = $faker->randomFloat(min: 1);
        $length = $faker->randomFloat(min: 1);

        yield [
            [
                'response' => [
                    'bins_packed' => [
                        ['bin_data' => ['w' => $width, 'h' => $height, 'd' => $length]],
                    ],
                ],
            ],
            new Package(new Dimension($width), new Dimension($height), new Dimension($length)),
        ];
    }

    #[Test, DataProvider('provideResponsePayloadToThrowException')]
    public function throwsExceptionWhenUnexpectedResponseIsReturnedByApi(array $givenPayload): void
    {
        $stub = $this->createStub(ClientInterface::class);
        $stub->method('sendRequest')
            ->willReturn(new Response(body: json_encode($givenPayload)));

        $calculator = new BinPackingBoxSizeCalculator($stub, '', '');

        $this->expectException(\UnexpectedValueException::class);

        $calculator->calculate(new ArrayCollection(), new ArrayCollection());
    }

    #[Test, DataProvider('provideResponsePayloadWithMatchingPackage')]
    public function returnsPackage(array $givenPayload, Package $expectedPackage): void
    {
        $stub = $this->createStub(ClientInterface::class);
        $stub->method('sendRequest')
            ->willReturn(new Response(body: json_encode($givenPayload)));

        $calculator = new BinPackingBoxSizeCalculator($stub, '', '');

        self::assertEquals(
            $expectedPackage,
            $calculator->calculate(new ArrayCollection(), new ArrayCollection()),
        );
    }
}
