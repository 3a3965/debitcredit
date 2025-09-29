<?php

namespace App\Tests\Domain\Loan;

use PHPUnit\Framework\TestCase;
use App\Domain\Loan\RuleEngine;
use App\Domain\Loan\Rule\ScoreRule;
use App\Domain\Entity\Client\Client;

class RuleEngineTest extends TestCase
{
    public function testEvaluateWithMultipleRules(): void
    {
        $client = new Client('Test', 30, 'PR', 1500, 400, '123', 'a@b.com', '+420');
        $rules = [new ScoreRule()];
        $engine = new RuleEngine($rules);

        $decision = $engine->evaluate($client, []);

        $this->assertFalse($decision->isApproved());
        $this->assertContains('Кредитный рейтинг ниже 500', $decision->getReasons());
    }
}
