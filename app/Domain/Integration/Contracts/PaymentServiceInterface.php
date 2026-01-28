<?php

declare(strict_types=1);

namespace App\Domain\Integration\Contracts;

interface PaymentServiceInterface
{
    public function createPayment(array $paymentData): array;

    public function getPaymentStatus(string $paymentId): string;

    public function refundPayment(string $paymentId, ?float $amount = null): bool;
}
