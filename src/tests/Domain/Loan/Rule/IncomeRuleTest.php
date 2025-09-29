<?php

namespace App\Tests\Domain\Loan\Rule;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\Rule\IncomeRule;
use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class IncomeRuleTest extends TestCase
{
    public function testIncomeBelowThresholdIsRejected(): void
    {
        $rule = new IncomeRule();
        $client = new Client('Test', 30, 'PR', 900, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertInstanceOf(RuleCheckResult::class, $result);
        $this->assertTrue($result->isRejected());
        $this->assertEquals(IncomeRule::$rejectReaon, $result->getReason());
    }

    public function testIncomeAboveThresholdIsApproved(): void
    {
        $rule = new IncomeRule();
        $client = new Client('Test', 30, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertFalse($result->isRejected());
    }
}
