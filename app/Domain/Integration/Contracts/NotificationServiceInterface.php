<?php

declare(strict_types=1);

namespace App\Domain\Integration\Contracts;

interface NotificationServiceInterface
{
    public function sendEmail(string $to, string $subject, string $body): bool;

    public function sendSms(string $phone, string $message): bool;
}
