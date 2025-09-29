<?php
namespace App\Domain\Loan\Validation;

class LoanDecision
{
    private bool $approved = true;
    private array $reasons = [];
    private array $adjustments = [];

    public function __construct(array $ruleResults = [])
    {
        foreach ($ruleResults as $result) {
            if ($result->isRejected()) {
                $this->approved = false;
                $this->reasons[] = $result->getReason();
            }

            if ($adjustments = $result->getAdjustments()) {
                $this->adjustments = array_merge($this->adjustments, $adjustments);
            }
        }
    }

    public function isApproved(): bool
    {
        return $this->approved;
    }

    public function getReasons(): array
    {
        return $this->reasons;
    }

    public function getAdjustments(): array
    {
        return $this->adjustments;
    }
}
