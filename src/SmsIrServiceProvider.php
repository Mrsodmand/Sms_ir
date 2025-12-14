<?php
namespace SmsIr;

use Illuminate\Support\ServiceProvider;

class SmsIrServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/smsir.php', 'smsir');

        $this->app->singleton('smsir', fn() =>
        new SmsIrClient(config('smsir'))
        );
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/../config/smsir.php' => config_path('smsir.php'),
        ], 'smsir-config');
    }
}
