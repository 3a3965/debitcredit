<?php

namespace App\Tests\Domain\Loan\Rule;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\Rule\RegionRule;
use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Validation\RuleCheckResult;

class RegionRuleTest extends TestCase
{
    public function testInvalidRegionIsRejected(): void
    {
        $rule = new RegionRule();
        $client = new Client('Test', 30, 'NY', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertTrue($result->isRejected());
        $this->assertEquals(RegionRule::$rejectReaon, $result->getReason());
    }

    public function testValidRegionIsApproved(): void
    {
        $rule = new RegionRule();
        $client = new Client('Test', 30, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $result = $rule->check($client, []);

        $this->assertFalse($result->isRejected());
    }
}
