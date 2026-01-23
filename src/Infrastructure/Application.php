<?php

namespace App\Infrastructure;

use App\Infrastructure\Exception\BadRequestException;
use Doctrine\ORM\EntityManager;
use GuzzleHttp\Psr7\Response;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final readonly class Application
{

    public function __construct(
        private EntityManager $entityManager,
        private RequestParser $requestParser,
    ) {
    }

    public function run(RequestInterface $request): ResponseInterface
    {
        try {
            $input = $this->requestParser->parse($request);

            return new Response(body: json_encode($input));
        } catch (BadRequestException $e) {
            return new Response($e->getCode(), body: json_encode(['error' => $e->getMessage()]));
        }
    }

}
