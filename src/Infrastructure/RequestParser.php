<?php

declare(strict_types=1);

namespace App\Infrastructure;

use App\Infrastructure\Exception\BadRequestException;
use Psr\Http\Message\RequestInterface;

final readonly class RequestParser
{
    public function parse(RequestInterface $request): array
    {
        if ($request->getMethod() !== 'POST' || $request->getUri()->getPath() !== '/pack') {
            throw new BadRequestException('Resource not known', 404);
        }

        if (!in_array('application/json', $request->getHeader('Content-Type'))) {
            throw new BadRequestException('Cannot handle Content-Type value');
        }

        $body = $request->getBody()->getContents();
        if (!json_validate($body)) {
            throw new BadRequestException('Provided body is not valid JSON string');
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new BadRequestException('Provided JSON string is not an array');
        }

        return $data;
    }
}
