<?php

namespace App\Providers;

use App\Models\ProductCollection;
use App\Models\User;
use App\Observers\UserObserver;
use App\Policies\ProductCollectionPolicy;
use App\Repositories\Contracts\SettingRepositoryInterface;
use App\Repositories\SettingRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(SettingRepositoryInterface::class, SettingRepository::class);
    }

    public function boot(): void
    {
        User::observe(UserObserver::class);
        Gate::policy(ProductCollection::class, ProductCollectionPolicy::class);
    }
}
