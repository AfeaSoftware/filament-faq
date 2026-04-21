<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\Resources\Faqs\Pages;

use Afea\Cms\Faq\Filament\Resources\Faqs\FaqResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFaq extends CreateRecord
{
    protected static string $resource = FaqResource::class;
}
