<?php

namespace Modules\Order\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Modules\Product\app\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function order() {
        return $this->belongsTo(Order::class, 'order_id');
    }
    public function product() {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
