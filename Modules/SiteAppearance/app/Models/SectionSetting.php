<?php

namespace Modules\SiteAppearance\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SectionSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = [];

    public static function boot() {
        parent::boot();

        static::saved(function () {
            cache()->forget('sectionSettings');
        });

        static::created(function () {
            cache()->forget('sectionSettings');
        });

        static::updated(function () {
            cache()->forget('sectionSettings');
        });

        static::deleted(function () {
            cache()->forget('sectionSettings');
        });
    }
    
}
