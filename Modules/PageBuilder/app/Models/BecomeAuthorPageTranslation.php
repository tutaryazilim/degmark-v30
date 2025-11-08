<?php

namespace Modules\PageBuilder\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PageBuilder\Database\factories\BecomeAuthorPageTranslationFactory;

class BecomeAuthorPageTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'become_author_page_id',
        'lang_code',
        'item_one_title',
        'item_two_title',
        'item_three_title',
        'item_four_title',
        'top_title',
        'title',
        'description',
    ];
    
    
}
