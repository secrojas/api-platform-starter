<?php

declare(strict_types=1);

namespace App\Infrastructure\Services\Mock;

use App\Domain\Integration\Contracts\PaymentServiceInterface;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MockPaymentService implements PaymentServiceInterface
{
    public function createPayment(array $paymentData): array
    {
        Log::info('MockPaymentService: createPayment', $paymentData);

        return [
            'id' => Str::uuid()->toString(),
            'status' => 'pending',
            'amount' => $paymentData['amount'] ?? 0,
            'currency' => $paymentData['currency'] ?? 'USD',
            'created_at' => now()->toIso8601String(),
        ];
    }

    public function getPaymentStatus(string $paymentId): string
    {
        Log::info('MockPaymentService: getPaymentStatus', ['id' => $paymentId]);

        return 'completed';
    }

    public function refundPayment(string $paymentId, ?float $amount = null): bool
    {
        Log::info('MockPaymentService: refundPayment', [
            'id' => $paymentId,
            'amount' => $amount,
        ]);

        return true;
    }
}
