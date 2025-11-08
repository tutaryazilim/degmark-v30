<?php

namespace Modules\Product\app\Models;

use App\Models\ShoppingCart;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Modules\Order\app\Models\OrderItem;

class Product extends Model {
    use HasFactory;

    public const STATUS_PENDING = 1;
    public const STATUS_SOFT_REJECTED = 2;
    public const STATUS_RESUBMITTED = 3;
    public const STATUS_APPROVED = 4;
    public const STATUS_HARD_REJECTED = 5;
    public const STATUS_DELETED = 6;

    public const PREVIEW_FILE_TYPE_IMAGE = 'image';
    public const PREVIEW_FILE_TYPE_VIDEO = 'video';
    public const PREVIEW_FILE_TYPE_AUDIO = 'audio';

    public const NOT_TRENDING = 0;
    public const TRENDING = 1;

    public const NOT_BEST_SELLING = 0;
    public const BEST_SELLING = 1;

    public const NOT_FEATURED = 0;
    public const FEATURED = 1;
    public const PUBLIC_DIR = "uploads/custom-images/";

    protected $fillable = [
        'user_id',
        'product_category_id',
        'product_sub_category_id',
        'title',
        'slug',
        'description',
        'options',
        'version',
        'demo_link',
        'tags',
        'thumbnail',
        'preview_type',
        'preview_image',
        'preview_video',
        'preview_audio',
        'main_file',
        'screenshots',
        'regular_price',
        'extended_price',
        'is_trending',
        'is_best_selling',
        'is_on_discount',
        'is_featured',
        'was_approved',
        'is_featured_at',
        'last_update_at',
        'price_updated_at',
        'status',
    ];

    protected $casts = [
        'options'     => 'array',
        'screenshots' => 'object',
    ];

    protected $dates = [
        'last_update_at',
        'last_discount_at',
        'price_updated_at',
    ];
    public function getFavoritedByClientAttribute() {
        $user = userAuth();

        if ($user) {
            return $this->relationLoaded('favoritedBy')
            ? $this->favoritedBy->contains($user->id)
            : $this->favoritedBy()->where('user_id', $user->id)->exists();
        }

        return false;
    }

    public function favoritedBy() {
        return $this->belongsToMany(User::class, 'favorite_product_user')->withTimestamps();
    }

    public function scopeFilterByVendor($query) {
        $isMultiVendor = isMultiVendor();

        $query->whereHas('author', function ($q) use ($isMultiVendor) {
            $q->where(function ($query) use ($isMultiVendor) {
                $query->where('is_admin', 1);

                if ($isMultiVendor) {
                    $query->orWhere(function ($subQuery) {
                        $subQuery->author()->unbanned()->active()->verify();
                    });
                }
            });
        });
    }
    public function scopePending($query) {
        $query->where('status', self::STATUS_PENDING);
    }

    public function isPending() {
        return $this->status == self::STATUS_PENDING;
    }

    public function scopeSoftRejected($query) {
        $query->where('status', self::STATUS_SOFT_REJECTED);
    }

    public function isSoftRejected() {
        return $this->status == self::STATUS_SOFT_REJECTED;
    }

    public function scopeResubmitted($query) {
        $query->where('status', self::STATUS_RESUBMITTED);
    }

    public function isResubmitted() {
        return $this->status == self::STATUS_RESUBMITTED;
    }

    public function scopeApproved($query) {
        $query->where('status', self::STATUS_APPROVED);
    }

    public function isApproved() {
        return $this->status == self::STATUS_APPROVED;
    }

    public function scopeHardRejected($query) {
        $query->where('status', self::STATUS_HARD_REJECTED);
    }

    public function isHardRejected() {
        return $this->status == self::STATUS_HARD_REJECTED;
    }

    public function scopeDeleted($query) {
        $query->where('status', self::STATUS_DELETED);
    }

    public function scopeNotDeleted($query) {
        $query->where('status', '!=', self::STATUS_DELETED);
    }

    public function isDeleted() {
        return $this->status == self::STATUS_DELETED;
    }

    public function isPreviewFileTypeImage() {
        return $this->preview_type == self::PREVIEW_FILE_TYPE_IMAGE;
    }

    public function isPreviewFileTypeVideo() {
        return $this->preview_type == self::PREVIEW_FILE_TYPE_VIDEO;
    }

    public function isPreviewFileTypeAudio() {
        return $this->preview_type == self::PREVIEW_FILE_TYPE_AUDIO;
    }

    public function hasUpdate() {
        return $this->productUpdate;
    }

    public function scopeTrending($query) {
        $query->where('is_trending', self::TRENDING);
    }

    public function isTrending() {
        return $this->is_trending == self::TRENDING;
    }
    public function scopeFeature($query) {
        $query->where('is_featured', self::FEATURED)->where('is_featured_at', '>', now());
    }

    public function scopeBestSelling($query) {
        $query->where('is_best_selling', self::BEST_SELLING);
    }

    public function isBestSelling() {
        return $this->is_best_selling == self::BEST_SELLING;
    }

    public function scopeFeatured($query) {
        $query->where('is_featured', self::FEATURED);
    }

    public function isFeatured() {
        return $this->is_featured == self::FEATURED;
    }

    public function scopeWhereReviewerCategories($query, $reviewer) {
        $categoryIds = $reviewer->categories->pluck('id')->toArray();
        return $query->whereIn('category_id', $categoryIds);
    }

    public function hasSales() {
        return $this->total_sales > 0;
    }

    public function hasChangelogs() {
        return $this->changelogs->count() > 0;
    }

    public function isRecentlyUpdated() {
        return $this->last_update_at >= Carbon::now()->subMonth();
    }

    public function getRegularPrice() {
        if (is_subscription()) {
            return $this->regular_price;
        }
        $fee = $this->category->regularBuyerFee($this->regular_price );
        return $this->regular_price + $fee;
    }
    public function getExtendedPrice() {
        if (is_subscription()) {
            return $this->extended_price;
        }
        $fee = $this->category->extendedBuyerFee($this->extended_price);
        return $this->extended_price + $fee;
    }

    public function getPriceAttribute() {
        $data['regular'] = $this->getRegularPrice();
        $data['extended'] = $this->getExtendedPrice();

        return (object) $data;
    }

    public static function getStatusOptions() {
        return [
            self::STATUS_PENDING       => __('Pending'),
            self::STATUS_SOFT_REJECTED => __('Soft Rejected'),
            self::STATUS_RESUBMITTED   => __('Resubmitted'),
            self::STATUS_APPROVED      => __('Approved'),
            self::STATUS_HARD_REJECTED => __('Hard Rejected'),
            self::STATUS_DELETED       => __('Deleted'),
        ];
    }

    public function getStatusName() {
        return self::getStatusOptions()[$this->status];
    }

    public function getThumbnailLink() {
        $image = $this->thumbnail ?? $this->preview_image;
        return asset(self::PUBLIC_DIR . $image);
    }

    public function getPreviewImageLink() {
        return asset(self::PUBLIC_DIR . $this->preview_image);
    }

    public function getPreviewVideoLink() {
        return asset(self::PUBLIC_DIR . $this->preview_video);
    }

    public function getPreviewAudioLink() {
        return asset(self::PUBLIC_DIR . $this->preview_audio);
    }

    public function getPreviewLink() {
        if ($this->isPreviewFileTypeVideo()) {
            return $this->getPreviewVideoLink();
        } elseif ($this->isPreviewFileTypeAudio()) {
            return $this->getPreviewAudioLink();
        } else {
            return $this->getPreviewImageLink();
        }
    }

    public function getScreenshotLinks() {
        if ($this->screenshots) {
            $screenshots = [];
            foreach ($this->screenshots as $screenshot) {
                $screenshots[] = asset(self::PUBLIC_DIR . $screenshot);
            }
            return (object) $screenshots;
        }
    }

    public function getImageLink() {
        if ($this->preview_image) {
            return $this->getPreviewImageLink();
        }
        return $this->getThumbnailLink();
    }
    public function getReviewsLink() {
        return route('admin.review.products.show',$this->slug);
    }

    public function getTags() {
        $tags = json_decode($this->tags, true);
        return implode(',', array_map(function ($tag) {
            return explode(':', $tag)[1] ?? $tag;
        }, $tags));
    }

    public function getDemoLink() {
        if ($this->demo_link) {
            return $this->demo_link;
        }
    }

    public function download() {
        $setting = cache()->get('setting');
        $siteName = Str::slug($setting->app_name);

        $filename = $siteName . '-' . time() . '-' . Str::slug($this->title) . '.' . File::extension($this->main_file);
        $path = storage_path("app/public/{$this->main_file}");

        if (!File::exists($path)) {
            abort(404, 'File not found.');
        }
        return response()->download($path, $filename);
    }

    public function getLink() {
        return route('products.show', [$this->slug]);
    }

    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function category() {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function subCategory() {
        return $this->belongsTo(ProductSubCategory::class, 'product_sub_category_id');
    }
    public function productUpdate() {
        return $this->hasOne(ProductUpdate::class, 'product_id');
    }

    public function histories() {
        return $this->hasMany(ProductHistory::class, 'product_id');
    }
    public function admin_latest_review() {
        return $this->hasOne(ProductHistory::class, 'product_id')
            ->whereNotNull('admin_id')
            ->latestOfMany()->select([
            'product_histories.id',
            'product_histories.product_id',
            'product_histories.admin_id',
            'product_histories.status',
        ]);
    }
    public function reviews() {
        return $this->hasMany(ProductReview::class, 'product_id');
    }

    public function order_items(): ?HasMany {
        return $this->hasMany(OrderItem::class, 'product_id');
    }
    public function comments() {
        return $this->hasMany(ProductComment::class, 'product_id');
    }

    public function carts() {
        return $this->hasMany(ShoppingCart::class, 'product_id');
    }

    public function deleteThumbnail() {
        if ($this->thumbnail && File::exists(public_path(self::PUBLIC_DIR . $this->thumbnail))) {
            unlink(public_path(self::PUBLIC_DIR . $this->thumbnail));
        }
    }

    public function deletePreviewImage() {
        if ($this->preview_image && File::exists(public_path(self::PUBLIC_DIR . $this->preview_image))) {
            unlink(public_path(self::PUBLIC_DIR . $this->preview_image));
        }
    }

    public function deletePreviewVideo() {
        if ($this->preview_video && File::exists(public_path(self::PUBLIC_DIR . $this->preview_video))) {
            unlink(public_path(self::PUBLIC_DIR . $this->preview_video));
        }
    }

    public function deletePreviewAudio() {
        if ($this->preview_audio && File::exists(public_path(self::PUBLIC_DIR . $this->preview_audio))) {
            unlink(public_path(self::PUBLIC_DIR . $this->preview_audio));
        }
    }
    public function deleteScreenshots() {
        if ($this->screenshots) {
            foreach ($this->screenshots as $screenshot) {
                if ($screenshot && File::exists(public_path(self::PUBLIC_DIR . $screenshot))) {
                    unlink(public_path(self::PUBLIC_DIR . $screenshot));
                }
            }
        }
    }

    public function deleteMainFile() {
        if ($this->main_file && File::exists(storage_path("app/public/{$this->main_file}"))) {
            File::delete(storage_path("app/public/{$this->main_file}"));
        }
    }

    public function deleteFiles() {
        $this->deleteThumbnail();
        $this->deletePreviewImage();
        $this->deletePreviewVideo();
        $this->deletePreviewAudio();
        $this->deleteScreenshots();
        $this->deleteMainFile();
    }
    public function softDelete() {
        $this->status = self::STATUS_DELETED;
        $this->update();
        if ($this->carts()->exists()) {
            $this->carts()->delete();
        }
        if ($this->favoritedBy()->exists()) {
            $this->favoritedBy()->detach();
        }
    }
    protected static function boot() {
        parent::boot();
        static::deleting(function ($product) {
            $product->deleteFiles();
            if ($product->productUpdate) {
                $product->productUpdate->deleteFiles();
            }

            if ($product->carts()->exists()) {
                $product->carts()->delete();
            }
            if ($product->favoritedBy()->exists()) {
                $product->favoritedBy()->detach();
            }
        });
    }

}
