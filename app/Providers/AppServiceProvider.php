<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit; // Add this line
use Illuminate\Http\Request;             // Add this line
use Illuminate\Support\Facades\RateLimiter;
use App\Models\JobPost;
use App\Policies\JobPostPolicy;
use Illuminate\Support\ServiceProvider;
use App\Console\Commands\GenerateLayoutsCommand;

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
        // define the 'api' rate limiter
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        if ($this->app->runningInConsole()) {
            $this->commands([
                GenerateLayoutsCommand::class,
            ]);
        }
    }

    protected $policies = [
        JobPost::class => JobPostPolicy::class,
    ];
}
