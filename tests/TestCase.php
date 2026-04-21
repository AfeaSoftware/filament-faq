<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Tests;

use Afea\Cms\Core\AfeaCmsCoreServiceProvider;
use Afea\Cms\Faq\AfeaFilamentFaqServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__.'/Fixtures/migrations');
    }

    protected function getPackageProviders($app): array
    {
        return [
            AfeaCmsCoreServiceProvider::class,
            AfeaFilamentFaqServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(random_bytes(32)));
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        $app['config']->set('cache.default', 'array');
    }
}
