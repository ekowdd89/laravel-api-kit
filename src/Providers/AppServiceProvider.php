<?php

namespace Alfabet\Providers;

use Illuminate\Support\AggregateServiceProvider;

class AppServiceProvider extends AggregateServiceProvider
{
    protected $providers = [
        RouteServiceProvider::class,
        DatabaseServiceProvider::class,
        JwtServiceProvider::class,
        RepositoriesServiceProvider::class
    ];
    public function register()
    {
        parent::register();
    }
}
