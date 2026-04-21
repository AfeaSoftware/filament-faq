<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Faq extends Model
{
    protected $fillable = [
        'faq_category_id',
        'question',
        'answer',
        'is_active',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        /** @var class-string<FaqCategory> $categoryClass */
        $categoryClass = config('afea-faq.models.faq_category', FaqCategory::class);

        return $this->belongsTo($categoryClass, 'faq_category_id');
    }

    /**
     * Reusable helper: fetch every model attached to this FAQ through the
     * polymorphic `faqables` pivot for the given morph class.
     *
     * @param  class-string<Model>  $relatedClass
     */
    public function attachedTo(string $relatedClass): MorphToMany
    {
        return $this->morphedByMany(
            $relatedClass,
            'faqable',
            'faqables',
            'faq_id',
            'faqable_id'
        );
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}
