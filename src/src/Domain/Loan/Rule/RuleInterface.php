<?php
namespace App\Domain\Loan\Rule;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

interface RuleInterface
{
    public function check(Client $client, array $loanData): RuleCheckResult;
}

