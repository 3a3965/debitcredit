<?php

namespace App\Tests\Domain\Loan\Rule;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\Rule\AgeRule;
use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class AgeRuleTest extends TestCase
{
    public function testAgeBelowMinimumIsRejected(): void
    {
        $rule = new AgeRule();
        $client = new Client('Test', 17, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertTrue($result->isRejected());
        $this->assertEquals(AgeRule::$rejectReaon, $result->getReason());
    }

    public function testAgeAboveMaximumIsRejected(): void
    {
        $rule = new AgeRule();
        $client = new Client('Test', 61, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertTrue($result->isRejected());
        $this->assertEquals(AgeRule::$rejectReaon, $result->getReason());
    }

    public function testAgeWithinRangeIsApproved(): void
    {
        $rule = new AgeRule();
        $client = new Client('Test', 35, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertFalse($result->isRejected());
    }
}
