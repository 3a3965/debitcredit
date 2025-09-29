<?php

namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class PragueRandomRejectRule implements RuleInterface
{
    public function check(Client $client, array $loanData): RuleCheckResult
    {
        if ($client->getRegion() === 'PR' && random_int(0, 1) === 1) {
            return new RuleCheckResult(
                rejected: true,
                reason: 'Клиент из Праги отклонён случайным образом.'
            );
        }

        return new RuleCheckResult(rejected: false);
    }
}
