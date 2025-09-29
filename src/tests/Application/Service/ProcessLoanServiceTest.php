<?php

namespace App\Tests\Application\Service;

use App\Domain\Loan\Validation\LoanDecision;
use App\Infrastructure\Repository\LoanRepository;
use PHPUnit\Framework\TestCase;
use App\Application\Service\ProcessLoanService;
use App\Application\Service\NotificationService;
use App\Domain\Entity\Client\Client;
use App\Domain\Loan\RuleEngine;

class ProcessLoanServiceTest extends TestCase
{
    public function testHandleSendsNotification(): void
    {
        $client = new Client('John', 35, 'PR', 1500, 600, '123', 'a@b.com', '+420');
        $loanData = [
            'name' => 'Personal Loan',
            'amount' => 1000,
            'rate' => 10,
            'start_date' => new \DateTimeImmutable('2024-01-01'),
            'end_date' => new \DateTimeImmutable('2024-12-31')
        ];

        $ruleEngine = $this->createMock(RuleEngine::class);
        $ruleEngine->method('evaluate')->willReturn(new LoanDecision([]));

        $notificationService = $this->createMock(NotificationService::class);
        $notificationService->expects($this->once())
            ->method('notifyLoanStatus')
            ->with($client, $this->anything());

        $loanRepo = $this->createMock(LoanRepository::class);

        $service = new ProcessLoanService($ruleEngine, $notificationService, $loanRepo);
        $decision = $service->handle($client, $loanData);

        $this->assertInstanceOf(LoanDecision::class, $decision);
    }
}
