<?php

namespace Modules\PageBuilder\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\PageBuilder\Database\factories\BecomeAuthorPageFactory;

class BecomeAuthorPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_one_image',
        'item_two_image',
        'item_three_image',
        'item_four_image',
        'image',
    ];

    public function getItemOneTitleAttribute(): ?string {
        return $this->translation->item_one_title;
    }
    public function getItemTwoTitleAttribute(): ?string {
        return $this->translation->item_two_title;
    }
    public function getItemThreeTitleAttribute(): ?string {
        return $this->translation->item_three_title;
    }
    public function getItemFourTitleAttribute(): ?string {
        return $this->translation->item_four_title;
    }
    public function getTopTitleAttribute(): ?string {
        return $this->translation->top_title;
    }
    public function getTitleAttribute(): ?string {
        return $this->translation->title;
    }

    public function getDescriptionAttribute(): ?string {
        return $this->translation->description;
    }

    public function translation(): ?HasOne {
        return $this->hasOne(BecomeAuthorPageTranslation::class)->where('lang_code', getSessionLanguage());
    }

    public function getTranslation($code): ?BecomeAuthorPageTranslation {
        return $this->hasOne(BecomeAuthorPageTranslation::class)
            ->where('lang_code', $code)
            ->first();
    }

    public function translations(): ?HasMany {
        return $this->hasMany(BecomeAuthorPageTranslation::class, 'become_author_page_id');
    }
}
