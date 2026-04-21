<?php

declare(strict_types=1);

namespace Afea\Cms\Faq\Tests\Fixtures\Models;

use Afea\Cms\Faq\Concerns\HasFaqs;
use Illuminate\Database\Eloquent\Model;

class TestArticle extends Model
{
    use HasFaqs;

    protected $table = 'test_articles';

    protected $fillable = ['title'];
}
