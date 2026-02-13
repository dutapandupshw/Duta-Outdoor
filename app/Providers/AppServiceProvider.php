<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // MATIKAN FK SAAT MIGRATION
        Schema::disableForeignKeyConstraints();
        
        Carbon::setLocale('id');
    }
}
