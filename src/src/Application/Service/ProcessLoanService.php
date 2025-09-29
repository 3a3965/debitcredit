<?php
namespace App\Application\Service;

use App\Domain\Entity\Client\Client;
use App\Domain\Entity\Loan\Loan;
use App\Domain\Loan\RuleEngine;
use App\Domain\Loan\Validation\LoanDecision;
use App\Infrastructure\Repository\LoanRepository;
use Psr\Log\LoggerInterface;

class ProcessLoanService
{
    public function __construct(
        private RuleEngine $ruleEngine,
        private NotificationService $notificationService,
        private LoanRepository $repo
    ) {}

    public function handle(Client $client, array $loanData): LoanDecision
    {
        $decision = $this->ruleEngine->evaluate($client, $loanData);

        if ($decision->isApproved()) {
            $loan = new Loan(
                $loanData['name'],
                $loanData['amount'],
                $loanData['rate'] + ($decision->getAdjustments()['rate_increase'] ?? 0),
                $loanData['start_date'],
                $loanData['end_date'],
                $client
            );

            $this->repo->save($loan);
        }

        $status = $decision->isApproved() ? 'одобрен' : 'отклонён';
        $this->notificationService->notifyLoanStatus($client, $status);

        return $decision;
    }
}
