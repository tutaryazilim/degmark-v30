<?php

namespace Modules\Subscription\app\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionPlan extends Model {
    use HasFactory;

    protected $fillable = ['plan_name', 'plan_price', 'serial', 'upload_products', 'featured_product_limit', 'feature_duration_days', 'status', 'icon'];

    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeInactive($query) {
        return $query->where('status', 0);
    }
    public function scopeNotFreePlan($query) {
        return $query->where('plan_price', '>', 0);
    }
    public function scopeFreePlan($query) {
        return $query->where('plan_price', '<=', 0)->orWhereNull('plan_price');
    }
    public function isFreePlan() {
        return is_null($this->plan_price) || $this->plan_price <= 0;
    }
    public function histories(): HasMany {
        return $this->hasMany(SubscriptionHistory::class, 'subscription_plan_id');
    }
    public function hasAlreadyReceivedFreePlan(): bool {
        $user_id =  userAuth()->id;
        return $this->histories()->where('user_id', $user_id)->exists();
    }
}
