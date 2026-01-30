<?php

namespace App\Providers;

use App\Models\Task;
use App\View\Components\TaskList;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Task::created(function () {
            TaskList::clearCache();
        });

        Task::updated(function () {
            TaskList::clearCache();
        });

        Task::deleted(function () {
            TaskList::clearCache();
        });
    }
}
