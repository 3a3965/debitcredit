<?php

namespace App\Tests\Application\Service;

use PHPUnit\Framework\TestCase;
use App\Application\Service\CreateClientService;
use App\Infrastructure\Repository\ClientRepository;
use App\Application\DTO\ClientInput;
use App\Domain\Entity\Client\Client;

class CreateClientServiceTest extends TestCase
{
    public function testHandleCreatesClient(): void
    {
        $repo = $this->createMock(ClientRepository::class);
        $repo->expects($this->once())
            ->method('save')
            ->with($this->isInstanceOf(Client::class));

        $service = new CreateClientService($repo);

        $input = new ClientInput();
        $input->name = 'John Doe';
        $input->age = 30;
        $input->region = 'PR';
        $input->income = 1500;
        $input->score = 600;
        $input->pin = '123-45-6789';
        $input->email = 'a@b.com';
        $input->phone = '+420123456789';

        $client = $service->handle($input);

        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('John Doe', $client->getName());
    }
}
