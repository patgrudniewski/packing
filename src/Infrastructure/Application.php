<?php

namespace App\Infrastructure;

use App\Infrastructure\Exception\BadRequestException;
use App\Infrastructure\Router\RouterInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final readonly class Application
{

    public function __construct(
        private RouterInterface $router,
    ) {
    }

    public function run(RequestInterface $request): ResponseInterface
    {
        try {
            $handler = $this->router->match($request);

            return new Response(body: json_encode($handler()));
        } catch (BadRequestException $e) {
            return new Response($e->getCode(), body: json_encode(['error' => $e->getMessage()]));
        }
    }

}
