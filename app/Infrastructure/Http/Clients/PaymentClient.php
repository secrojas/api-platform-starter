<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Clients;

class PaymentClient extends BaseHttpClient
{
    public function __construct()
    {
        parent::__construct(
            baseUrl: config('integrations.payment.url', ''),
            defaultHeaders: [
                'Authorization' => 'Bearer ' . config('integrations.payment.key', ''),
            ],
        );
    }

    public function createPayment(array $paymentData): array
    {
        return $this->post('/payments', $paymentData);
    }

    public function getPaymentStatus(string $paymentId): string
    {
        $response = $this->get("/payments/{$paymentId}");

        return $response['status'] ?? 'unknown';
    }

    public function refundPayment(string $paymentId, ?float $amount = null): bool
    {
        try {
            $data = $amount !== null ? ['amount' => $amount] : [];
            $this->post("/payments/{$paymentId}/refund", $data);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
