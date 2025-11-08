<?php

namespace Modules\PageBuilder\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AboutUsPage extends Model {
    use HasFactory;

    protected $fillable = [
        'image',
    ];

    public function getTitleAttribute(): ?string {
        return $this->translation->title;
    }

    public function getDescriptionAttribute(): ?string {
        return $this->translation->description;
    }

    public function translation(): ?HasOne {
        return $this->hasOne(AboutUsPageTranslation::class)->where('lang_code', getSessionLanguage());
    }

    public function getTranslation($code): ?AboutUsPageTranslation {
        return $this->hasOne(AboutUsPageTranslation::class)
            ->where('lang_code', $code)
            ->first();
    }

    public function translations(): ?HasMany {
        return $this->hasMany(AboutUsPageTranslation::class, 'about_us_page_id');
    }
}
