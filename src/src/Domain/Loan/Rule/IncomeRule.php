<?php

namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class IncomeRule implements RuleInterface
{
    public static $rejectReaon = 'Доход клиента меньше $1000/мес.';

    public function check(Client $client, array $loanData): RuleCheckResult
    {
        if ($client->getIncome() < 1000) {
            return new RuleCheckResult(
                rejected: true,
                reason: static::$rejectReaon
            );
        }

        return new RuleCheckResult(rejected: false);
    }
}
