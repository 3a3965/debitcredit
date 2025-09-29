<?php
namespace App\Domain\Loan;

use App\Domain\Entity\Client\Client;
use App\Domain\Loan\Rule\RuleInterface;
use App\Domain\Loan\Validation\LoanDecision;

class RuleEngine
{
    /** @var RuleInterface[] */
    private array $rules = [];

    /**
     * @param iterable<RuleInterface> $rules
     */
    public function __construct(iterable $rules = [])
    {
        $this->rules = is_array($rules) ? $rules : iterator_to_array($rules);
    }

    public function evaluate(Client $client, array $loanData = []): LoanDecision
    {
        $results = [];
        foreach ($this->rules as $rule) {
            $results[] = $rule->check($client, $loanData);
        }

        return new LoanDecision($results);
    }
}
