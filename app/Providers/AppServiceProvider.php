<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(\App\Services\Tenancy\TenantTransaction::class, fn ($app) =>
            new \App\Services\Tenancy\TenantTransaction($app['db']->connection()));
        $this->app->scoped(\App\Services\Tenancy\OrganizationProvisioner::class, fn ($app) =>
            new \App\Services\Tenancy\OrganizationProvisioner($app['db']->connection()));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
