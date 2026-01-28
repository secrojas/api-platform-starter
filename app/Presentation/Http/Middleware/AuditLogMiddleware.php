<?php

declare(strict_types=1);

namespace App\Presentation\Http\Middleware;

use App\Infrastructure\Logging\AuditLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditLogMiddleware
{
    public function __construct(
        private readonly AuditLogger $auditLogger
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldAudit($request, $response)) {
            $this->logRequest($request, $response);
        }

        return $response;
    }

    private function shouldAudit(Request $request, Response $response): bool
    {
        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'])) {
            return false;
        }

        if ($response->getStatusCode() >= 400) {
            return false;
        }

        return true;
    }

    private function logRequest(Request $request, Response $response): void
    {
        $user = $request->user();
        $actorId = $user?->id ?? 'anonymous';

        $this->auditLogger->log(
            action: strtolower($request->method()) . '.' . $request->path(),
            actorId: $actorId,
            context: [
                'method' => $request->method(),
                'path' => $request->path(),
                'status' => $response->getStatusCode(),
            ]
        );
    }
}
