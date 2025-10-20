<?php

namespace App\Providers;

use App\{
    Repositories\Auth\AuthRepositoryInterface,
    Repositories\Auth\AuthRepository,
    Repositories\Resources\Region\RegionRepositoryInterface,
    Repositories\Resources\Region\RegionRepository
};
use App\Repositories\People\Agent\AgentRepository;
use App\Repositories\People\Agent\AgentRepositoryInterface;
use Illuminate\{
    Support\ServiceProvider
};

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(RegionRepositoryInterface::class, RegionRepository::class);
        $this->app->bind(AgentRepositoryInterface::class, AgentRepository::class);
    }

    public function boot(): void
    {

    }
}
