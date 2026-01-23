<?php

declare(strict_types=1);

namespace App\Infrastructure\UseCase;

use App\Application\UseCase\CalculateSmallestPossiblePackageUseCaseInterface;
use App\Domain\Model\Package;
use Doctrine\Common\Collections\Collection;

final readonly class CalculateSmallestPossiblePackageUseCase implements
    CalculateSmallestPossiblePackageUseCaseInterface
{
    public function handle(Collection $productCollection): Package
    {
        throw new \Exception('Not implemented');
    }
}
