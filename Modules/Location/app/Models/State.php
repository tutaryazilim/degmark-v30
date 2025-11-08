<?php

namespace Modules\Location\app\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class State extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'slug','country_id', 'status',
    ];

    public function getNameAttribute(): ?string {
        return $this->translation->name;
    }

    public function translation(): ?HasOne {
        return $this->hasOne(StateTranslation::class)->where('lang_code', getSessionLanguage());
    }

    public function getTranslation($code): ?StateTranslation {
        return $this->hasOne(StateTranslation::class)->where('lang_code', $code)->first();
    }

    public function translations(): ?HasMany {
        return $this->hasMany(StateTranslation::class, 'state_id');
    }
    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function country(): ?BelongsTo {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function cities(): ?HasMany {
        return $this->hasMany(City::class, 'state_id');
    }
}
