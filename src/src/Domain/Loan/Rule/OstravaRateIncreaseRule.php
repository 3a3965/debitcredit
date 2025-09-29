<?php

namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class OstravaRateIncreaseRule implements RuleInterface
{
    public function check(Client $client, array $loanData): RuleCheckResult
    {
        if ($client->getRegion() === 'OS') {
            return new RuleCheckResult(
                rejected: false,
                adjustments: ['rate_increase' => 5]
            );
        }

        return new RuleCheckResult(rejected: false);
    }
}
