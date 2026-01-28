<?php

declare(strict_types=1);

namespace App\Providers;

use App\Domain\Auth\Services\AuthenticationService;
use App\Domain\Integration\Contracts\ExternalUserServiceInterface;
use App\Domain\Integration\Contracts\NotificationServiceInterface;
use App\Domain\Integration\Contracts\PaymentServiceInterface;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Domain\User\Services\UserDomainService;
use App\Infrastructure\Logging\AuditLogger;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentUserRepository;
use App\Infrastructure\Services\External\ExternalUserService;
use App\Infrastructure\Services\External\NotificationService;
use App\Infrastructure\Services\External\PaymentService;
use App\Infrastructure\Services\Mock\MockExternalUserService;
use App\Infrastructure\Services\Mock\MockNotificationService;
use App\Infrastructure\Services\Mock\MockPaymentService;
use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerRepositories();
        $this->registerDomainServices();
        $this->registerExternalServices();
        $this->registerInfrastructureServices();
    }

    private function registerRepositories(): void
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );
    }

    private function registerDomainServices(): void
    {
        $this->app->bind(UserDomainService::class, function ($app) {
            return new UserDomainService(
                $app->make(UserRepositoryInterface::class)
            );
        });

        $this->app->bind(AuthenticationService::class, function ($app) {
            return new AuthenticationService(
                $app->make(UserRepositoryInterface::class)
            );
        });
    }

    private function registerExternalServices(): void
    {
        $useMocks = config('integrations.use_mocks', true);

        if ($useMocks) {
            $this->app->bind(ExternalUserServiceInterface::class, MockExternalUserService::class);
            $this->app->bind(NotificationServiceInterface::class, MockNotificationService::class);
            $this->app->bind(PaymentServiceInterface::class, MockPaymentService::class);
        } else {
            $this->app->bind(ExternalUserServiceInterface::class, ExternalUserService::class);
            $this->app->bind(NotificationServiceInterface::class, NotificationService::class);
            $this->app->bind(PaymentServiceInterface::class, PaymentService::class);
        }
    }

    private function registerInfrastructureServices(): void
    {
        $this->app->singleton(AuditLogger::class);
    }

    public function boot(): void
    {
        //
    }
}
