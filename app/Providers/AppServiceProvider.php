<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Src\Contracts\Services\OrderServiceInterface;
use Src\Contracts\Services\PetrolStationServiceInterface;
use Src\Contracts\Services\RiderAssignmentServiceInterface;
use Src\Contracts\Services\RiderServiceInterface;
use Src\Contracts\Services\RoleServiceInterface;
use Src\Contracts\Services\UserRoleServiceInterface;
use Src\Contracts\Services\UserServiceInterface;
use Src\Services\OrderService;
use Src\Services\PetrolStationService;
use Src\Services\RiderAssignmentService;
use Src\Services\RiderService;
use Src\Services\RoleService;
use Src\Services\UserRoleService;
use Src\Services\UserService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(RoleServiceInterface::class, RoleService::class);
        $this->app->bind(UserRoleServiceInterface::class, UserRoleService::class);
        $this->app->bind(PetrolStationServiceInterface::class, PetrolStationService::class);
        $this->app->bind(OrderServiceInterface::class, OrderService::class);
        $this->app->bind(RiderServiceInterface::class, RiderService::class);
        $this->app->bind(RiderAssignmentServiceInterface::class, RiderAssignmentService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
