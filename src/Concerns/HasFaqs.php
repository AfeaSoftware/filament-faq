<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Concerns;

use Afea\Cms\Faq\Models\Faq;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * Apply to any content model (blog post, custom page, solution, service, ...)
 * to expose a polymorphic `faqs()` relationship through the `faqables` pivot.
 *
 * The relationship carries an `order` pivot column so each host decides the
 * order of its own FAQ list independently.
 */
trait HasFaqs
{
    public function faqs(): MorphToMany
    {
        /** @var class-string<Faq> $faqClass */
        $faqClass = config('afea-faq.models.faq', Faq::class);

        return $this->morphToMany(
            $faqClass,
            'faqable',
            'faqables',
            'faqable_id',
            'faq_id'
        )
            ->withPivot('order')
            ->orderBy('faqables.order');
    }

    public function attachFaq(Faq|int $faq, int $order = 0): void
    {
        $faqId = $faq instanceof Faq ? $faq->id : $faq;

        $this->faqs()->syncWithoutDetaching([$faqId => ['order' => $order]]);
    }

    public function detachFaq(Faq|int $faq): void
    {
        $faqId = $faq instanceof Faq ? $faq->id : $faq;

        $this->faqs()->detach($faqId);
    }

    /**
     * @param  array<int, int>  $faqIds  Ordered list; array index becomes pivot order.
     */
    public function syncFaqs(array $faqIds): void
    {
        $payload = [];

        foreach (array_values($faqIds) as $index => $id) {
            $payload[$id] = ['order' => $index];
        }

        $this->faqs()->sync($payload);
    }

    /**
     * @return Collection<int, Faq>
     */
    public function activeFaqs(): Collection
    {
        return $this->faqs()->active()->get();
    }
}
