<?php

declare(strict_types=1);

namespace App\Domain\Integration\ValueObjects;

final readonly class ApiCredentials
{
    public function __construct(
        private string $apiKey,
        private ?string $apiSecret = null,
        private ?string $baseUrl = null,
    ) {}

    public function apiKey(): string
    {
        return $this->apiKey;
    }

    public function apiSecret(): ?string
    {
        return $this->apiSecret;
    }

    public function baseUrl(): ?string
    {
        return $this->baseUrl;
    }

    public function hasSecret(): bool
    {
        return $this->apiSecret !== null;
    }
}
