<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\Mock;

use App\Domain\Integration\Contracts\NotificationServiceInterface;
use Illuminate\Support\Facades\Log;

class MockNotificationService implements NotificationServiceInterface
{
    public function sendEmail(string $to, string $subject, string $body): bool
    {
        Log::info('MockNotificationService: sendEmail', [
            'to' => $to,
            'subject' => $subject,
            'body_length' => strlen($body),
        ]);

        return true;
    }

    public function sendSms(string $phone, string $message): bool
    {
        Log::info('MockNotificationService: sendSms', [
            'phone' => $phone,
            'message_length' => strlen($message),
        ]);

        return true;
    }
}
