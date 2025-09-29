<?php

namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class RegionRule implements RuleInterface
{
    public static $rejectReaon = 'Кредит доступен только клиентам из регионов PR, BR, OS.';

    private array $allowedRegions = ['PR', 'BR', 'OS'];

    public function check(Client $client, array $loanData): RuleCheckResult
    {
        if (!in_array($client->getRegion(), $this->allowedRegions, true)) {
            return new RuleCheckResult(
                rejected: true,
                reason: static::$rejectReaon
            );
        }

        return new RuleCheckResult(rejected: false);
    }
}
