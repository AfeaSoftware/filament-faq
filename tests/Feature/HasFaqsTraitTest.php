<?php

declare(strict_types=1);

use Afea\Cms\Faq\Models\Faq;
use Afea\Cms\Faq\Tests\Fixtures\Models\TestArticle;

it('attaches and detaches faqs polymorphically', function (): void {
    $article = TestArticle::create(['title' => 'Post']);
    $faq = Faq::create(['question' => 'Q', 'answer' => 'A']);

    $article->attachFaq($faq);

    expect($article->fresh()->faqs)->toHaveCount(1);

    $article->detachFaq($faq);

    expect($article->fresh()->faqs)->toHaveCount(0);
});

it('respects pivot order when listing faqs', function (): void {
    $article = TestArticle::create(['title' => 'Post']);
    $a = Faq::create(['question' => 'A', 'answer' => 'a']);
    $b = Faq::create(['question' => 'B', 'answer' => 'b']);
    $c = Faq::create(['question' => 'C', 'answer' => 'c']);

    $article->syncFaqs([$c->id, $a->id, $b->id]);

    expect($article->fresh()->faqs->pluck('question')->all())
        ->toBe(['C', 'A', 'B']);
});

it('syncs faqs, replacing prior attachments', function (): void {
    $article = TestArticle::create(['title' => 'Post']);
    $a = Faq::create(['question' => 'A', 'answer' => 'a']);
    $b = Faq::create(['question' => 'B', 'answer' => 'b']);

    $article->syncFaqs([$a->id, $b->id]);
    $article->syncFaqs([$b->id]);

    expect($article->fresh()->faqs)->toHaveCount(1)
        ->and($article->fresh()->faqs->first()->id)->toBe($b->id);
});

it('does not duplicate attachments on repeated attach calls', function (): void {
    $article = TestArticle::create(['title' => 'Post']);
    $faq = Faq::create(['question' => 'Q', 'answer' => 'A']);

    $article->attachFaq($faq);
    $article->attachFaq($faq);

    expect($article->fresh()->faqs)->toHaveCount(1);
});

it('filters only active faqs via activeFaqs()', function (): void {
    $article = TestArticle::create(['title' => 'Post']);
    $active = Faq::create(['question' => 'A', 'answer' => 'a', 'is_active' => true]);
    $inactive = Faq::create(['question' => 'B', 'answer' => 'b', 'is_active' => false]);

    $article->syncFaqs([$active->id, $inactive->id]);

    expect($article->activeFaqs())->toHaveCount(1)
        ->and($article->activeFaqs()->first()->id)->toBe($active->id);
});

it('cascades the faqables pivot when a faq is deleted', function (): void {
    $article = TestArticle::create(['title' => 'Post']);
    $faq = Faq::create(['question' => 'Q', 'answer' => 'A']);

    $article->attachFaq($faq);
    $faq->delete();

    expect($article->fresh()->faqs)->toHaveCount(0);
});

it('reverses the attachedTo helper from faq to host class', function (): void {
    $a = TestArticle::create(['title' => 'One']);
    $b = TestArticle::create(['title' => 'Two']);
    $faq = Faq::create(['question' => 'Q', 'answer' => 'A']);

    $a->attachFaq($faq);
    $b->attachFaq($faq);

    $hosts = $faq->attachedTo(TestArticle::class)->get();

    expect($hosts)->toHaveCount(2)
        ->and($hosts->pluck('title')->all())->toContain('One', 'Two');
});
