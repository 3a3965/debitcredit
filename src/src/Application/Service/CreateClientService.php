<?php
namespace App\Application\Service;

use App\Application\DTO\ClientInput;
use App\Domain\Entity\Client\Client;
use App\Infrastructure\Repository\ClientRepository;

class CreateClientService
{
    public function __construct(private ClientRepository $repo) {}

    public function handle(ClientInput $input): Client
    {
        if ($this->repo->findOneBy(['pin' => $input->pin])) {
            throw new \DomainException('Клиент с таким PIN уже существует.');
        }

        $client = new Client(
            $input->name,
            $input->age,
            $input->region,
            $input->income,
            $input->score,
            $input->pin,
            $input->email,
            $input->phone
        );

        $this->repo->save($client);
        return $client;
    }
}

