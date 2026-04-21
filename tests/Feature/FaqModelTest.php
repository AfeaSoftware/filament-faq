<?php

declare(strict_types=1);

use Afea\Cms\Faq\Models\Faq;
use Afea\Cms\Faq\Models\FaqCategory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

it('creates a faq with a category', function (): void {
    $category = FaqCategory::create(['name' => 'General']);

    $faq = Faq::create([
        'faq_category_id' => $category->id,
        'question' => 'What is Laravel?',
        'answer' => '<p>A PHP framework.</p>',
        'order' => 1,
        'is_active' => true,
    ]);

    expect($faq->fresh()->category->name)->toBe('General')
        ->and($category->fresh()->faqs)->toHaveCount(1);
});

it('nulls the category on the faq when the category is deleted', function (): void {
    $category = FaqCategory::create(['name' => 'X']);
    $faq = Faq::create([
        'faq_category_id' => $category->id,
        'question' => 'Q',
        'answer' => 'A',
    ]);

    $category->delete();

    expect($faq->fresh()->faq_category_id)->toBeNull();
});

it('exposes active and ordered scopes', function (): void {
    Faq::create(['question' => 'A', 'answer' => 'a', 'is_active' => true, 'order' => 2]);
    Faq::create(['question' => 'B', 'answer' => 'b', 'is_active' => true, 'order' => 1]);
    Faq::create(['question' => 'C', 'answer' => 'c', 'is_active' => false, 'order' => 0]);

    $faqs = Faq::query()->active()->ordered()->get();

    expect($faqs)->toHaveCount(2)
        ->and($faqs->pluck('question')->all())->toBe(['B', 'A']);
});

it('resolves configurable model classes', function (): void {
    $faq = Faq::create(['question' => 'Q', 'answer' => 'A']);

    expect($faq->category())->toBeInstanceOf(
        BelongsTo::class
    );
});
