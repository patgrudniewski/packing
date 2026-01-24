<?php

use App\Infrastructure\Application;
use App\Infrastructure\Calculator\BinPackingBoxSizeCalculator;
use App\Infrastructure\Calculator\BoxSizeCalculator;
use App\Infrastructure\Calculator\FallbackBoxSizeCalculator;
use App\Infrastructure\Router\UseCaseRequestMatcher;
use App\Infrastructure\UseCase\CalculateSmallestPossiblePackageUseCase;
use Doctrine\ORM\EntityManager;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Message;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Uri;

/** @var EntityManager $entityManager */
$entityManager = require __DIR__ . '/src/bootstrap.php';

$request = new Request('POST', new Uri('http://localhost/pack'), ['Content-Type' => 'application/json'], $argv[1]);

$application = new Application(
    new UseCaseRequestMatcher(
        new CalculateSmallestPossiblePackageUseCase(
            new FallbackBoxSizeCalculator(
                new BinPackingBoxSizeCalculator(
                    new Client(['base_uri' => 'https://global-api.3dbinpacking.com']),
                    $_ENV['BIN_PACKING_USERNAME'] ?? throw new Exception('Username for 3DBinPackaging not defined'),
                    $_ENV['BIN_PACKING_API_KEY'] ?? throw new Exception('API key for 3DBinPackaging'),
                ),
                new BoxSizeCalculator(),
            ),
            $entityManager,
        ),
    ),
);
$response = $application->run($request);

echo "<<< In:\n" . Message::toString($request) . "\n\n";
echo ">>> Out:\n" . Message::toString($response) . "\n\n";
