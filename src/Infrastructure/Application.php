<?php

namespace App\Infrastructure;

use App\Infrastructure\Exception\BadRequestException;
use App\Infrastructure\Router\RequestMatcherInterface;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final readonly class Application
{

    public function __construct(
        private RequestMatcherInterface $matcher,
    ) {
    }

    public function run(RequestInterface $request): ResponseInterface
    {
        try {
            $handler = $this->matcher->match($request);

            return new Response(body: json_encode($handler()));
        } catch (BadRequestException $exception) {
            return new Response($exception->getCode(), body: json_encode(['error' => $exception->getMessage()]));
        } catch (\UnexpectedValueException|\InvalidArgumentException $exception) {
            return new Response(400, body: json_encode(['error' => $exception->getMessage()]));
        } catch (\Throwable) {
            return new Response(500, body: json_encode(['error' => 'Unhandled exception']));
        }
    }

}
