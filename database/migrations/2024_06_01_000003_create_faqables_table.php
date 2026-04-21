<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faqables', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faq_id')->constrained('faqs')->cascadeOnDelete();
            $table->morphs('faqable');
            $table->integer('order')->default(0);
            $table->timestamps();

            $table->unique(['faq_id', 'faqable_type', 'faqable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqables');
    }
};
