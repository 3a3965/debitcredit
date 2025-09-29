<?php
namespace App\Presentation\Api\Controller;

use App\Application\DTO\ClientInput;
use App\Application\Service\CreateClientService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Serializer\Exception\NotEncodableValueException;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/clients')]
class ClientController extends AbstractController
{
    public function __construct(
        private CreateClientService $createClientService,
        private SerializerInterface $serializer,
        private ValidatorInterface $validator
    ) {}

    #[Route('/create', name: 'api_clients_create', methods: ['POST'])]
    public function create(Request $request): JsonResponse
    {
        try {
            $input = $this->serializer->deserialize(
                $request->getContent(),
                ClientInput::class,
                'json'
            );
        } catch (NotEncodableValueException $e) {
            return $this->json([
                'status' => 'error',
                'error' => 'Invalid JSON format'
            ], Response::HTTP_BAD_REQUEST);
        }

        $errors = $this->validator->validate($input);
        if (count($errors) > 0) {
            return $this->json([
                'status' => 'error',
                'error' => (string) $errors
            ], Response::HTTP_BAD_REQUEST);
        }

        try{
            $client = $this->createClientService->handle($input);
        } catch (\Throwable $e) {
            return $this->json([
                'status' => 'error',
                'error' => $e->getMessage()
            ], Response::HTTP_BAD_REQUEST);
        }

        return $this->json(['status' => 'ok', 'id' => $client->getId()], Response::HTTP_CREATED);
    }
}
