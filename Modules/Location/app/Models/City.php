<?php

namespace Modules\Location\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Location\Database\factories\CityFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class City extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'slug','state_id', 'status',
    ];

    public function getNameAttribute(): ?string {
        return $this->translation->name;
    }

    public function translation(): ?HasOne {
        return $this->hasOne(CityTranslation::class)->where('lang_code', getSessionLanguage());
    }

    public function getTranslation($code): ?CityTranslation {
        return $this->hasOne(CityTranslation::class)->where('lang_code', $code)->first();
    }

    public function translations(): ?HasMany {
        return $this->hasMany(CityTranslation::class, 'city_id');
    }
    public function scopeActive($query) {
        return $query->where('status', 1);
    }
    
    public function state(): ?BelongsTo {
        return $this->belongsTo(State::class, 'state_id');
    }
}
