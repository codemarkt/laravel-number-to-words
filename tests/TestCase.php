<?php

declare(strict_types=1);

namespace CodeMarkt\NumberToWords\Tests;

use CodeMarkt\NumberToWords\NumberToWordsServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            NumberToWordsServiceProvider::class,
        ];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('number-to-words.locale', 'tr');
        $app['config']->set('number-to-words.fallback_locale', 'en');
        $app['config']->set('number-to-words.case', 'lowercase');
        $app['config']->set('number-to-words.separator', ' ');
    }
}
