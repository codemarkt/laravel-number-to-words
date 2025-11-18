<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords;

use Illuminate\Support\ServiceProvider;

class NumberToWordsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/number-to-words.php', 'number-to-words');

        $this->app->singleton(NumberToWordsService::class, function ($app) {
            return new NumberToWordsService($app['translator']);
        });

        $this->app->alias(NumberToWordsService::class, 'number-to-words');
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/number-to-words.php' => config_path('number-to-words.php'),
        ], 'number-to-words-config');

        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'number-to-words');

        $this->publishes([
            __DIR__ . '/../resources/lang' => $this->app->langPath('vendor/number-to-words'),
        ], 'number-to-words-lang');
    }
}
