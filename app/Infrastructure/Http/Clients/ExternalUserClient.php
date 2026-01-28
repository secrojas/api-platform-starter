<?php

declare(strict_types=1);

namespace App\Infrastructure\Http\Clients;

class ExternalUserClient extends BaseHttpClient
{
    public function __construct()
    {
        parent::__construct(
            baseUrl: config('integrations.external_user.url', ''),
            defaultHeaders: [
                'Authorization' => 'Bearer ' . config('integrations.external_user.key', ''),
            ],
        );
    }

    public function findUser(string $externalId): ?array
    {
        try {
            return $this->get("/users/{$externalId}");
        } catch (\Exception $e) {
            return null;
        }
    }

    public function syncUser(array $userData): bool
    {
        try {
            $this->post('/users/sync', $userData);

            return true;
        } catch (\Exception $e) {
            return false;
        }
    }
}
