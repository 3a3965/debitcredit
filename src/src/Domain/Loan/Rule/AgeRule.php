<?php

namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class AgeRule implements RuleInterface
{
    public static $rejectReaon = 'Возраст клиента должен быть от 18 до 60 лет.';

    public function check(Client $client, array $loanData): RuleCheckResult
    {
        $age = $client->getAge();

        if ($age < 18 || $age > 60) {
            return new RuleCheckResult(
                rejected: true,
                reason: static::$rejectReaon
            );
        }

        return new RuleCheckResult(rejected: false);
    }
}
