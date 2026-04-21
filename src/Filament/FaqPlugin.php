<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament;

use Afea\Cms\Core\Filament\Plugins\BaseCmsPlugin;
use Afea\Cms\Faq\Filament\Resources\FaqCategories\FaqCategoryResource;
use Afea\Cms\Faq\Filament\Resources\Faqs\FaqResource;
use Filament\Panel;

final class FaqPlugin extends BaseCmsPlugin
{
    public function id(): string
    {
        return 'faq';
    }

    public function label(): string
    {
        return 'FAQ';
    }

    public function installCommand(): string
    {
        return 'afea:install:faq';
    }

    public function register(Panel $panel): void
    {
        $this->resources = [
            FaqResource::class,
            FaqCategoryResource::class,
        ];

        parent::register($panel);
    }
}
