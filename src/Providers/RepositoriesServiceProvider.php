<?php

namespace Alfabet\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoriesServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(\Alfabet\Http\Contracts\BaseContract::class, \Alfabet\Http\Repositories\BaseRepository::class);
        $this->app->bind(\Alfabet\Http\Contracts\UserContract::class, \Alfabet\Http\Repositories\Auth\UserRepository::class);
    }
    public function boot() {}
}
