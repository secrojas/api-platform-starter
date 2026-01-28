<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\External;

use App\Domain\Integration\Contracts\PaymentServiceInterface;
use App\Infrastructure\Http\Clients\PaymentClient;

class PaymentService implements PaymentServiceInterface
{
    public function __construct(
        private readonly PaymentClient $client
    ) {}

    public function createPayment(array $paymentData): array
    {
        return $this->client->createPayment($paymentData);
    }

    public function getPaymentStatus(string $paymentId): string
    {
        return $this->client->getPaymentStatus($paymentId);
    }

    public function refundPayment(string $paymentId, ?float $amount = null): bool
    {
        return $this->client->refundPayment($paymentId, $amount);
    }
}
