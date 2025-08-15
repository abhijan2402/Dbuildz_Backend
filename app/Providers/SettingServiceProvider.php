<?php

// app/Providers/SettingServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;

class SettingServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Skip during CLI (to avoid issues during config:cache, etc.)
        if ($this->app->runningInConsole()) return;

        try {
            $settings = Setting::pluck('value', 'key')->toArray();

            // Dynamically inject Razorpay keys into config
            config([
                'services.razorpay.key'    => $settings['site_key'] ?? env('RAZORPAY_KEY'),
                'services.razorpay.secret' => $settings['secret_key'] ?? env('RAZORPAY_SECRET'),
            ]);
        } catch (\Throwable $e) {
            \Log::error('Failed to load dynamic Razorpay keys', ['error' => $e->getMessage()]);
        }
    }

    public function register()
    {
        //
    }
}
