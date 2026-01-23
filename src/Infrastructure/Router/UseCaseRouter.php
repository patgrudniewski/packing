<?php

declare(strict_types=1);

namespace App\Infrastructure\Router;

use App\Infrastructure\Exception\BadRequestException;
use App\Infrastructure\Model\Factory\ProductCollectionFactory;
use Psr\Http\Message\RequestInterface;

/**
 * @TODO: it can be implemented as nice use-case resolver/router
 *        but because of YAGNI (we're having single use case defined)
 *        it is omitted
 */
final readonly class UseCaseRouter implements RouterInterface
{
    /**
     * @TODO: it can be implemented as nice use-case resolver/router
     *        but because of YAGNI (we're having single use case defined)
     *        it is omitted
     */
    public function match(RequestInterface $request): \Closure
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

        $collection = ProductCollectionFactory::fromArray($data);

        return fn (): \JsonSerializable => new class implements \JsonSerializable
        {
            public function jsonSerialize(): null
            {
                return null;
            }
        };
    }
}
