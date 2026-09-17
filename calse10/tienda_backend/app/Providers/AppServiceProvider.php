<?php

namespace App\Providers;

use App\Domain\Producto\Repositories\ProductoRepository;
use App\Infrastructure\Persistence\Eloquent\EloquentProductoRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ProductoRepository::class, EloquentProductoRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
    
}
