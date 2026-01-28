<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Clients;

class NotificationClient extends BaseHttpClient
{
    public function __construct()
    {
        parent::__construct(
            baseUrl: config('integrations.notification.url', ''),
            defaultHeaders: [
                'Authorization' => 'Bearer ' . config('integrations.notification.key', ''),
            ],
        );
    }

    public function sendEmail(string $to, string $subject, string $body): bool
    {
        try {
            $this->post('/email/send', [
                'to' => $to,
                'subject' => $subject,
                'body' => $body,
            ]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function sendSms(string $phone, string $message): bool
    {
        try {
            $this->post('/sms/send', [
                'phone' => $phone,
                'message' => $message,
            ]);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
