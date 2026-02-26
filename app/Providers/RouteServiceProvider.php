<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class RouteServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        RateLimiter::for('sms-send', function (Request $request) {
            $project = $request->attributes->get('project');

            $by = is_object($project) && isset($project->id)
                ? 'project:'.$project->id
                : 'ip:'.$request->ip();

            $perMinute = (int) config('sms.rate_limit_per_minute', 60);

            return Limit::perMinute($perMinute)->by($by);
        });
    }
}

