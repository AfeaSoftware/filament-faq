<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Console\Commands;

use Illuminate\Console\Command;

use function Laravel\Prompts\confirm;
use function Laravel\Prompts\info;
use function Laravel\Prompts\warning;

final class InstallFaqCommand extends Command
{
    protected $signature = 'afea:install:faq
                            {--force : Overwrite existing configuration files}
                            {--no-migrate : Skip running database migrations}';

    protected $description = 'Publish and install the Afea Filament FAQ module.';

    public function handle(): int
    {
        info('Installing afea/filament-faq...');

        $this->publishConfig();
        $this->publishTranslations();

        if (! $this->option('no-migrate')) {
            $this->runMigrations();
        }

        $this->announceNextSteps();

        info('FAQ module installed.');

        return self::SUCCESS;
    }

    private function publishConfig(): void
    {
        $configPath = config_path('afea-faq.php');
        $force = (bool) $this->option('force');

        if (file_exists($configPath) && ! $force) {
            warning('config/afea-faq.php already exists — skipped. Use --force to overwrite.');

            return;
        }

        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-faq-config',
            '--force' => $force,
        ]);

        info('Published config/afea-faq.php.');
    }

    private function publishTranslations(): void
    {
        $this->callSilent('vendor:publish', [
            '--tag' => 'afea-faq-translations',
            '--force' => (bool) $this->option('force'),
        ]);

        info('Published translations.');
    }

    private function runMigrations(): void
    {
        if (! confirm('Run FAQ migrations now?', default: true)) {
            warning('Skipped migrations. Run `php artisan migrate` later.');

            return;
        }

        $this->call('migrate', ['--force' => true]);
    }

    private function announceNextSteps(): void
    {
        $this->newLine();
        $this->line('  Next steps:');
        $this->line('    1. Register the plugin in your Filament panel:');
        $this->line('       ->plugin(\\Afea\\Cms\\Faq\\Filament\\FaqPlugin::make())');
        $this->line('    2. To attach FAQs to a content model, add the `HasFaqs` trait:');
        $this->line('       use \\Afea\\Cms\\Faq\\Concerns\\HasFaqs;');
        $this->line('    3. Add the relation manager on its resource:');
        $this->line('       use \\Afea\\Cms\\Faq\\Filament\\RelationManagers\\FaqsRelationManager;');
        $this->newLine();
    }
}
