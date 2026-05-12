<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{

    public function register()
    {

    }

    public function boot()
    {
        \Spatie\Activitylog\Models\Activity::saving(function (\Spatie\Activitylog\Models\Activity $activity) {
            $activity->properties = $activity->properties->merge([
                'ip_address' => request()->ip(),
                'x_forwarded_for' => request()->header('X-Forwarded-For'),
                'user_agent' => request()->userAgent()
            ]);
        });
    }
}
