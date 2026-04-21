<?php

declare(strict_types=1);

namespace Afea\Cms\Faq;

use Afea\Cms\Faq\Console\Commands\InstallFaqCommand;
use Illuminate\Support\ServiceProvider;

final class AfeaFilamentFaqServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/afea-faq.php',
            'afea-faq'
        );
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../resources/lang', 'afea-faq');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/afea-faq.php' => config_path('afea-faq.php'),
            ], 'afea-faq-config');

            $this->publishes([
                __DIR__.'/../database/migrations' => database_path('migrations'),
            ], 'afea-faq-migrations');

            $this->publishes([
                __DIR__.'/../resources/lang' => $this->app->langPath('vendor/afea-faq'),
            ], 'afea-faq-translations');

            $this->commands([
                InstallFaqCommand::class,
            ]);
        }
    }
}
