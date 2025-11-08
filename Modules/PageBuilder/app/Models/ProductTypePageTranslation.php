<?php

namespace Modules\PageBuilder\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductTypePageTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_type_page_id',
        'lang_code',
        'title',
        'description',
    ];
}
