<?php

namespace Alfabet\Providers;

use Alfabet\Middlewares\EnsureTokenValid;
use Carbon\Laravel\ServiceProvider;
use Illuminate\Contracts\Routing\UrlGenerator;
use Illuminate\Foundation\Events\DiagnosingHealth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    protected ?string $namespace = null;


    public function register(): void
    {
        $this->booted(function () {
            if (! is_null($this->namespace)) {
                $this->app[UrlGenerator::class]->setRootControllerNamespace($this->namespace);
            }
            if ($this->app->routesAreCached()) {
                $this->app->booted(function () {
                    require $this->app->getCachedRoutesPath();
                });
            } else {
                $this->app->call([$this, 'routing']);
                $this->app->booted(function () {
                    $this->app['router']->getRoutes()->refreshNameLookups();
                    $this->app['router']->getRoutes()->refreshActionLookups();
                });
            }
        });
    }

    public function routing(): void
    {
        Route::prefix('api/v1')
            ->group($this->app->path('Routes/ApiV1.php'));
        Route::get('/health', function () {
            Event::dispatch(new DiagnosingHealth());
            return response()->json(['message' => 'OK'], 200);
        });
    }
}
