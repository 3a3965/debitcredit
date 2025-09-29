<?php
namespace App\Presentation\Api\Controller;

use App\Application\Service\ProcessLoanService;
use App\Infrastructure\Repository\ClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/loans')]
class LoanController extends AbstractController
{
    public function __construct(
        private ProcessLoanService $processLoanService,
        private ClientRepository $clientRepo
    ) {}

    #[Route('/apply/{id}', name: 'loan_apply', methods: ['POST'])]
    public function apply(int $id): JsonResponse
    {
        $client = $this->clientRepo->find($id);
        if (!$client instanceof \App\Domain\Entity\Client\Client) {
            return $this->json([
                'success' => false,
                'message' => 'Клиент не найден'
            ], 404);
        }

        $loanData = [
            'name' => 'Personal Loan',
            'amount' => 1000,
            'rate' => 10,
            'start_date' => new \DateTimeImmutable('2024-01-01'),
            'end_date' => new \DateTimeImmutable('2024-12-31'),
        ];

        $decision = $this->processLoanService->handle($client, $loanData);

        return $this->json([
            'success' => $decision->isApproved(),
            'reasons' => $decision->getReasons(),
            'adjustments' => $decision->getAdjustments()
        ]);
    }
}
