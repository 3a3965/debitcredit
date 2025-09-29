<?php
namespace App\Domain\Loan\Validation;

class RuleCheckResult
{
    public function __construct(
        private bool $rejected,
        private ?string $reason = null,
        private array $adjustments = []
    ) {}

    public function isRejected(): bool
    {
        return $this->rejected;
    }

    public function getReason(): ?string
    {
        return $this->reason;
    }

    public function getAdjustments(): array
    {
        return $this->adjustments;
    }
}
