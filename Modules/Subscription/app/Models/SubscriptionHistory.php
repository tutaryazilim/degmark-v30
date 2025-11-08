<?php

namespace Modules\Subscription\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Modules\Order\app\Models\Order;

class SubscriptionHistory extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [];

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function order() {
        return $this->belongsTo(Order::class, 'order_id');
    }
    public function subscription_plan() {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    protected static function boot() {
        parent::boot();

        static::creating(function ($user) {
            $user->uuid = Str::uuid();
        });

        static::created(function () {
            Cache::forget('pending_transactions');
        });

        static::deleted(function () {
            Cache::forget('pending_transactions');
        });

        static::updated(function () {
            Cache::forget('pending_transactions');
        });

        static::saved(function () {
            Cache::forget('pending_transactions');
        });
    }
}
