<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\External;

use App\Domain\Integration\Contracts\NotificationServiceInterface;
use App\Infrastructure\Http\Clients\NotificationClient;

class NotificationService implements NotificationServiceInterface
{
    public function __construct(
        private readonly NotificationClient $client
    ) {}

    public function sendEmail(string $to, string $subject, string $body): bool
    {
        return $this->client->sendEmail($to, $subject, $body);
    }

    public function sendSms(string $phone, string $message): bool
    {
        return $this->client->sendSms($phone, $message);
    }
}
