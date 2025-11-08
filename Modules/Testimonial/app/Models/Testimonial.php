<?php

namespace Modules\Testimonial\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'image',
        'name',
        'designation',
        'comment',
        'rating',
        'status',
    ];

    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeInactive($query) {
        return $query->where('status', 0);
    }
    public static function boot() {
        parent::boot();

        static::saved(function () {
            cache()->forget('testimonials');
        });

        static::created(function () {
            cache()->forget('testimonials');
        });

        static::updated(function () {
            cache()->forget('testimonials');
        });

        static::deleted(function () {
            cache()->forget('testimonials');
        });
    }
}
