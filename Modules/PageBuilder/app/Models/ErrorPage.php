<?php

namespace Modules\PageBuilder\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ErrorPage extends Model {
    use HasFactory;

    protected $fillable = [
        'image',
    ];

    public function getButtonTextAttribute(): ?string {
        return $this->translation->button_text;
    }
    public function getTitleAttribute(): ?string {
        return $this->translation->title;
    }

    public function translation(): ?HasOne {
        return $this->hasOne(ErrorPageTranslation::class)->where('lang_code', getSessionLanguage());
    }

    public function getTranslation($code): ?ErrorPageTranslation {
        return $this->hasOne(ErrorPageTranslation::class)
            ->where('lang_code', $code)
            ->first();
    }

    public function translations(): ?HasMany {
        return $this->hasMany(ErrorPageTranslation::class, 'error_page_id');
    }
}
