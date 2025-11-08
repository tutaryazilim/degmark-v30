<?php

namespace Modules\Location\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StateTranslation extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'state_id',
        'lang_code',
        'name',
    ];

    public function state(): ?BelongsTo {
        return $this->belongsTo(State::class, 'state_id');
    }
}
