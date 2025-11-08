<?php

namespace Modules\Order\app\Models;

use App\Models\User;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Subscription\app\Models\SubscriptionHistory;

class Order extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['order_status'];

    /**
     * @return mixed
     */
    public const TYPE_PRODUCT = 1;
    public const TYPE_SUBSCRIPTION = 2;
    public function user() {
        return $this->belongsTo(User::class);
    }
    public function order_items(): HasMany {
        return $this->hasMany(OrderItem::class, 'order_id');
    }
    public function subscription_plan(): HasOne {
        return $this->hasOne(SubscriptionHistory::class, 'order_id');
    }
    public function scopeDraft($query) {
        return $query->where('order_status', OrderStatus::DRAFT);
    }
    public function scopeSuccess($query) {
        return $query->where(['order_status'=> OrderStatus::COMPLETED,'payment_status'=> OrderStatus::COMPLETED]);
    }
    public function scopePaymentPending($query) {
        return $query->where('payment_status', 'pending');
    }
    public function scopePaymentSuccess($query) {
        return $query->where('payment_status', OrderStatus::COMPLETED);
    }
}
