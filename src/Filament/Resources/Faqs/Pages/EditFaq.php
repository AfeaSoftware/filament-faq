<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\Resources\Faqs\Pages;

use Afea\Cms\Faq\Filament\Resources\Faqs\FaqResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFaq extends EditRecord
{
    protected static string $resource = FaqResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
