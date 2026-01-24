<?php

declare(strict_types=1);

namespace App\Infrastructure\Router;

use Psr\Http\Message\RequestInterface;

interface RequestMatcherInterface
{
    /**
     * @return \Closure(): \JsonSerializable
     */
    public function match(RequestInterface $request): \Closure;
}
