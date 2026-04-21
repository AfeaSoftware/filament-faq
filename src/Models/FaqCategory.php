<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FaqCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public function faqs(): HasMany
    {
        /** @var class-string<Faq> $faqClass */
        $faqClass = config('afea-faq.models.faq', Faq::class);

        return $this->hasMany($faqClass);
    }
}
