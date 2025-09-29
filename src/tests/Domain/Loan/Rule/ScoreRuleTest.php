<?php

namespace App\Tests\Domain\Loan\Rule;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\Rule\ScoreRule;
use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class ScoreRuleTest extends TestCase
{
    public function testScoreBelowThresholdIsRejected(): void
    {
        $rule = new ScoreRule();
        $client = new Client('Test', 30, 'PR', 1500, 400, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertInstanceOf(RuleCheckResult::class, $result);
        $this->assertTrue($result->isRejected());
        $this->assertEquals(ScoreRule::$rejectReaon, $result->getReason());
    }

    public function testScoreAboveThresholdIsApproved(): void
    {
        $rule = new ScoreRule();
        $client = new Client('Test', 30, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertFalse($result->isRejected());
    }
}
