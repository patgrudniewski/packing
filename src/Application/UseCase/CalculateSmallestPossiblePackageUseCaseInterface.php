<?php

declare(strict_types=1);

namespace App\Application\UseCase;

use App\Domain\Model\Package;
use Doctrine\Common\Collections\Collection;

interface CalculateSmallestPossiblePackageUseCaseInterface
{
    public function handle(Collection $productCollection): Package;
}
