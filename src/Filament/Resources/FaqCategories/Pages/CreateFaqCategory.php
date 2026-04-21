<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Filament\Resources\FaqCategories\Pages;

use Afea\Cms\Faq\Filament\Resources\FaqCategories\FaqCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFaqCategory extends CreateRecord
{
    protected static string $resource = FaqCategoryResource::class;
}
