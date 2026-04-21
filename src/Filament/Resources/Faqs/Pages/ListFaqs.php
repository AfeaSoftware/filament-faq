<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\Resources\Faqs\Pages;

use Afea\Cms\Faq\Filament\Resources\Faqs\FaqResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFaqs extends ListRecords
{
    protected static string $resource = FaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
