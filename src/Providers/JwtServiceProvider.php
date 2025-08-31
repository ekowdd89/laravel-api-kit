<?php

namespace Alfabet\Providers;

use Illuminate\Support\ServiceProvider;
use Tymon\JWTAuth\Providers\LaravelServiceProvider as JwtBaseProvider;

class JwtServiceProvider extends ServiceProvider
{
    public function boot(): void {}
    public function register(): void
    {
        $this->app->register(JwtBaseProvider::class);
    }
}
