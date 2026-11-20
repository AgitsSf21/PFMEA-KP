<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Paginator::useBootstrap();

        if (!class_exists('App\Http\Controllers\DfmeaController')) {
            class_alias(\App\Http\Controllers\Dfmea\DfmeaController::class, 'App\Http\Controllers\DfmeaController');
        }
        if (!class_exists('App\Http\Controllers\PfmeaController')) {
            class_alias(\App\Http\Controllers\Pfmea\PfmeaController::class, 'App\Http\Controllers\PfmeaController');
        }
        if (!class_exists('App\Http\Controllers\QcpcController')) {
            class_alias(\App\Http\Controllers\Qcpc\QcpcController::class, 'App\Http\Controllers\QcpcController');
        }
    }
}
