<?php

namespace App\Providers;

use App\Modules\Auth\Contracts\AuthUserServiceContract;
use App\Modules\Auth\Models\User;
use App\Modules\Auth\Observers\UserObserver;
use App\Modules\Auth\Services\AuthUserService;
use App\Modules\Provider\Contracts\CategoryServiceContract;
use App\Modules\Provider\Services\CategoryService;
use App\Modules\Provider\Services\ProviderService;
use App\Modules\Provider\Contracts\ProviderServiceContract;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthUserServiceContract::class, AuthUserService::class);
        $this->app->bind(ProviderServiceContract::class, ProviderService::class);
        $this->app->bind(CategoryServiceContract::class, CategoryService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
    }
}
