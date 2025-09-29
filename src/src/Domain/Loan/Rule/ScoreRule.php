<?php
namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class ScoreRule implements RuleInterface
{
    public static $rejectReaon = 'Кредитный рейтинг ниже 500';

    public function check(Client $client, array $loanData): RuleCheckResult
    {
        if ($client->getScore() <= 500) {
            return new RuleCheckResult(
                rejected: true,
                reason: static::$rejectReaon
            );
        }

        return new RuleCheckResult(rejected: false);
    }
}
