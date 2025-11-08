<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\app\Models\Product;

class ShoppingCart extends Model {
    use HasFactory;

    protected $fillable = [
        'user_id',
        'product_id',
        'price_type',
    ];

    public const PRICE_TYPE_REGULAR = 1;
    public const PRICE_TYPE_EXTENDED = 2;

    public static function getPriceTypes() {
        return [
            self::PRICE_TYPE_REGULAR  => __('Regular price'),
            self::PRICE_TYPE_EXTENDED => __('Extend price'),
        ];
    }
    public static function getPriceTypeLabel($type) {
        return self::getPriceTypes()[$type] ?? __('Unknown Price');
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
