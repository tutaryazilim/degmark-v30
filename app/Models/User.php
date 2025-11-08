<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\UserStatus;
use Laravel\Sanctum\HasApiTokens;
use Modules\Order\app\Models\Order;
use Modules\Location\app\Models\City;
use Modules\Location\app\Models\State;
use Modules\Order\app\Models\OrderItem;
use Modules\Product\app\Models\Product;
use Illuminate\Notifications\Notifiable;
use Modules\Location\app\Models\Country;
use Modules\Kyc\app\Models\KycVerification;
use Modules\Product\app\Models\ProductReview;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Modules\Subscription\app\Models\SubscriptionHistory;

class User extends Authenticatable {
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'email_verified_at',
        'password',
        'phone',
        'designation',
        'gender',
        'country_id',
        'state_id',
        'city_id',
        'zip_code',
        'agree_policy',
        'address',
        'about_me',
        'my_skill',
        'facebook',
        'pinterest',
        'dribbble',
        'twitter',
        'linkedIn',
        'image',
        'forget_password_token',
        'verification_token',
        'is_banned',
        'status',
        'is_admin',
        'is_author',
        'kyc_verify',
        'remember_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function favoriteProducts() {
        return $this->belongsToMany(Product::class, 'favorite_product_user')->withTimestamps();
    }

    public function scopeActive($query) {
        return $query->where('status', UserStatus::ACTIVE);
    }

    public function scopeInactive($query) {
        return $query->where('status', UserStatus::DEACTIVE);
    }

    public function scopeBanned($query) {
        return $query->where('is_banned', UserStatus::BANNED);
    }

    public function scopeUnbanned($query) {
        return $query->where('is_banned', UserStatus::UNBANNED);
    }

    public function socialite() {
        return $this->hasMany(SocialiteCredential::class, 'user_id');
    }

    public function scopeVerify($query) {
        return $query->where('email_verified_at', '!=', null);
    }
    public function scopeAdminUser($query) {
        return $query->where('is_admin', true);
    }
    public function scopeNotAdminUser($query) {
        return $query->where('is_admin', false);
    }
    public function scopeOnlyAuthor($query) {
        return $query->where('is_admin', false)->where('is_author',true);
    }
    public function scopeAuthor($query) {
        return $query->where('is_author',true);
    }
    public function scopeKycVerify($query) {
        return $query->where('kyc_verify', true);
    }
    public function product_reviews(): HasMany {
        return $this->hasMany(ProductReview::class, 'user_id');
    }
    public function products(): HasMany {
        return $this->hasMany(Product::class, 'user_id');
    }
    public function orders(): HasMany {
        return $this->hasMany(Order::class, 'user_id');
    }
    public function order_items(): HasMany {
        return $this->hasMany(OrderItem::class, 'user_id');
    }
    public function plan_usage_tracker(): HasOne {
        return $this->hasOne(PlanUsageTracker::class, 'user_id');
    }
    public function subscription_histories(): HasMany {
        return $this->hasMany(SubscriptionHistory::class, 'user_id');
    }
    public function carts():HasMany {
        return $this->hasMany(ShoppingCart::class, 'user_id');
    }
    public function getCartCountAttribute() {
        return $this->carts()->count();
    }
    public function getCartTotalAttribute() {
        return $this->carts->sum(function ($cart) {
            return $cart->price_type == ShoppingCart::PRICE_TYPE_EXTENDED
                ? $cart->product->getExtendedPrice()
                : $cart->product->getRegularPrice();
        });
    }
    public function country(): BelongsTo {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function state(): BelongsTo {
        return $this->belongsTo(State::class, 'state_id');
    }
    public function city(): BelongsTo {
        return $this->belongsTo(City::class, 'city_id');
    }
    public function kyc_verification(): HasOne {
        return $this->hasOne(KycVerification::class, 'user_id');
    }
    public function isKycApproved() {
        return $this?->kyc_verification?->isApproved();
    }
    public function isKycPending() {
        return $this?->kyc_verification?->isPending();
    }
    public function isKycRejected() {
        return $this?->kyc_verification?->isRejected();
    }
}
