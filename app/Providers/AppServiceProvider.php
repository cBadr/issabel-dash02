<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\CdrRepositoryInterface;
use App\Repositories\Eloquent\CdrRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // ربط واجهة مستودع CDR بالتنفيذ الفعلي
        $this->app->bind(CdrRepositoryInterface::class, CdrRepository::class);
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}
