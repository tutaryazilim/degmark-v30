<?php

namespace Modules\PageBuilder\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PageBuilder\Database\factories\ErrorPageTranslationFactory;

class ErrorPageTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'error_page_id',
        'lang_code',
        'title',
        'button_text',
    ];
}
