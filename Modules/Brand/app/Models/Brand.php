<?php

namespace Modules\Brand\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $guarded = ['id'];
    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeInactive($query) {
        return $query->where('status', 0);
    }
    public static function boot() {
        parent::boot();

        static::saved(function () {
            cache()->forget('partners');
        });

        static::created(function () {
            cache()->forget('partners');
        });

        static::updated(function () {
            cache()->forget('partners');
        });

        static::deleted(function () {
            cache()->forget('partners');
        });
    }

}
