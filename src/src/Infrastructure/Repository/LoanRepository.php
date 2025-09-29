<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Loan\Loan;
use Doctrine\Persistence\ManagerRegistry;

class LoanRepository extends AbstractRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Loan::class);
    }
}
