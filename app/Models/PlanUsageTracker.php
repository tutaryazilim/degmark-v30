<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanUsageTracker extends Model {
    use HasFactory;
    protected $fillable = ['user_id', 'upload_product_limit', 'used_upload_count', 'featured_product_limit', 'used_featured_count'];
    protected $casts = [
        'featured_product_limit' => 'array',
        'used_featured_count'    => 'array',
    ];
    public function getFeaturedProductLimitAttribute($value): array|null
{
    return json_decode($value, true);
}

public function getUsedFeaturedCountAttribute($value): array|null
{
    return json_decode($value, true);
}
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
