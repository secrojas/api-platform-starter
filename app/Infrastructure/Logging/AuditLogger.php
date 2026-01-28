<?php

declare(strict_types=1);

namespace App\Infrastructure\Logging;

use Illuminate\Support\Facades\Log;

class AuditLogger
{
    public function log(
        string $action,
        string $actorId,
        ?string $targetType = null,
        ?string $targetId = null,
        array $context = [],
    ): void {
        $data = [
            'action' => $action,
            'actor_id' => $actorId,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'correlation_id' => request()->header('X-Correlation-ID'),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'timestamp' => now()->toIso8601String(),
            'context' => $context,
        ];

        Log::channel('audit')->info($action, $data);
    }

    public function userCreated(string $actorId, string $userId): void
    {
        $this->log('user.created', $actorId, 'User', $userId);
    }

    public function userUpdated(string $actorId, string $userId, array $changes = []): void
    {
        $this->log('user.updated', $actorId, 'User', $userId, ['changes' => $changes]);
    }

    public function userDeleted(string $actorId, string $userId): void
    {
        $this->log('user.deleted', $actorId, 'User', $userId);
    }

    public function userLoggedIn(string $userId): void
    {
        $this->log('auth.login', $userId);
    }

    public function userLoggedOut(string $userId): void
    {
        $this->log('auth.logout', $userId);
    }

    public function permissionGranted(string $actorId, string $userId, string $permission): void
    {
        $this->log('permission.granted', $actorId, 'User', $userId, ['permission' => $permission]);
    }

    public function permissionRevoked(string $actorId, string $userId, string $permission): void
    {
        $this->log('permission.revoked', $actorId, 'User', $userId, ['permission' => $permission]);
    }

    public function roleAssigned(string $actorId, string $userId, string $role): void
    {
        $this->log('role.assigned', $actorId, 'User', $userId, ['role' => $role]);
    }

    public function roleRemoved(string $actorId, string $userId, string $role): void
    {
        $this->log('role.removed', $actorId, 'User', $userId, ['role' => $role]);
    }
}
