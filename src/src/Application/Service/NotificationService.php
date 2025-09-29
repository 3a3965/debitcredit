<?php
namespace App\Application\Service;

use App\Domain\Entity\Client\Client;
use Psr\Log\LoggerInterface;

class NotificationService
{
    public function __construct(private LoggerInterface $notificationsLogger) {}

    public function notifyLoanStatus(Client $client, string $status): void
    {
        $this->notificationsLogger->info(sprintf(
            '[%s] Уведомление клиенту %s: Кредит %s',
            (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            $client->getName(),
            $status
        ));
    }
}
