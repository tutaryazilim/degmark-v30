<?php

namespace Modules\Location\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CityTranslation extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'city_id',
        'lang_code',
        'name',
    ];

    public function city(): ?BelongsTo {
        return $this->belongsTo(City::class, 'city_id');
    }
}
