<?php

namespace App\Infrastructure\Repository;

use App\Domain\Entity\Client\Client;
use Doctrine\Persistence\ManagerRegistry;

class ClientRepository extends AbstractRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Client::class);
    }
}
