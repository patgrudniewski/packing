<?php

declare(strict_types=1);

namespace App\Infrastructure\Router;

use App\Application\UseCase\CalculateSmallestPossiblePackageUseCaseInterface;
use App\Infrastructure\Exception\BadRequestException;
use App\Infrastructure\Model\Factory\ProductCollectionFactory;
use Psr\Http\Message\RequestInterface;

/**
 * @TODO: it can be implemented as matcher handling multiple types of use cases
 *        but because of YAGNI (we're having single use case defined)
 *        it is omitted
 */
final readonly class UseCaseRequestMatcher implements RequestMatcherInterface
{
    public function __construct(
        private CalculateSmallestPossiblePackageUseCaseInterface $useCase,
    ) {
    }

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

        /**
         * @TODO: request to use case parameters conversion
         *        should be done by separate service,
         *        but due to existential types problem
         *        there is no sense in spending time solving the problem
         *        when only one type of input is being handled by the app
         */
        $collection = ProductCollectionFactory::fromArray($data);

        return fn (): \JsonSerializable => $this->useCase->handle($collection);
    }
}
