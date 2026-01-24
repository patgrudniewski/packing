<?php

declare(strict_types=1);

namespace App\Infrastructure\UseCase;

use App\Application\UseCase\CalculateSmallestPossiblePackageUseCaseInterface;
use App\Domain\Model\Package;
use App\Infrastructure\Calculator\BoxSizeCalculatorInterface;
use App\Infrastructure\Entity\Packaging;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\Persistence\ObjectManager;

final readonly class CalculateSmallestPossiblePackageUseCase implements
    CalculateSmallestPossiblePackageUseCaseInterface
{
    public function __construct(
        private BoxSizeCalculatorInterface $calculator,
        private ObjectManager $objectManager,
    ) {
    }

    public function handle(Collection $products): Package
    {
        return $this->calculator->calculate(
            $products,
            new ArrayCollection($this->objectManager->getRepository(Packaging::class)->findAll()),
        );
    }
}
