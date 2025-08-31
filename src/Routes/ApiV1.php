<?php

use Illuminate\Contracts\Container\BindingResolutionException;
use Illuminate\Routing\Router;

try {
    $route = app()->make(Router::class);
} catch (BindingResolutionException $e) {
    abort(500, $e->getMessage());
}


$route->group(['prefix' => 'auth'], function (Router $route) {
    $route->post('login', \Alfabet\Actions\Auth\Authenticate::class);
    $route->post('register', \Alfabet\Actions\Auth\RegisterAction::class);
    $route->get('profile', \Alfabet\Actions\Auth\GetProfile::class);
    $route->get('users', \Alfabet\Actions\User\GetUserAction::class);
});
$route->group(['prefix' => 'test', 'middleware' => 'jwt.auth'], function (Router $route) {
    $route->get('', function () {
        return response()->json(['message' => 'OK'], 200);
    });
});
