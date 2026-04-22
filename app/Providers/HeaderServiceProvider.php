<?php

namespace App\Providers;

use App\Models\Manufacturer;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use App\Infrastructure\Media;
use Request;
//use Auth;

class HeaderServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot(){
//        view()->composer(['admin/*'],function ($view) {
//        });
        view()->composer(['*'],function ($view){

        });

    }

    /**
     * Register the application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
