<?php

namespace Modules\Product\app\Models;

use App\Scopes\SortByIdScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductCategory extends Model {
    use HasFactory;
    protected static function booted() {
        static::addGlobalScope(new SortByIdScope);
    }
    protected $fillable = [
        'name',
        'slug',
        'image',
        'seo_title',
        'seo_description',
        'fee_type',
        'regular_buyer_fee',
        'extended_buyer_fee',
        'regular_content',
        'extend_content',
        'file_type',
        'thumbnail_width',
        'thumbnail_height',
        'preview_image_height',
        'preview_image_width',
        'maximum_screenshots',
        'main_file_types',
        'max_preview_file_size',
        'views',
        'sort_id',
        'status',
    ];

    public const FILE_TYPE_FILE_WITH_IMAGE_PREVIEW = 1;
    public const FILE_TYPE_FILE_WITH_VIDEO_PREVIEW = 2;
    public const FILE_TYPE_FILE_WITH_AUDIO_PREVIEW = 3;
    public const FEE_TYPE_AMOUNT = 1;
    public const FEE_TYPE_PERCENTAGE = 2;
    public function isFileTypeFileWithImagePreview() {
        return $this->file_type == self::FILE_TYPE_FILE_WITH_IMAGE_PREVIEW;
    }
    public function isFileTypeFileWithVideoPreview() {
        return $this->file_type == self::FILE_TYPE_FILE_WITH_VIDEO_PREVIEW;
    }
    public function isFileTypeFileWithAudioPreview() {
        return $this->file_type == self::FILE_TYPE_FILE_WITH_AUDIO_PREVIEW;
    }
    public static function getFeeTypes() {
        return [
            self::FEE_TYPE_AMOUNT     => __('Amount'),
            self::FEE_TYPE_PERCENTAGE => __('Percentage'),
        ];
    }

    public static function getFileTypeOptions() {
        return [
            self::FILE_TYPE_FILE_WITH_IMAGE_PREVIEW => __('Image Preview'),
            self::FILE_TYPE_FILE_WITH_VIDEO_PREVIEW => __('Video Preview'),
            self::FILE_TYPE_FILE_WITH_AUDIO_PREVIEW => __('Audio Preview'),
        ];
    }
    public function isFeeTypeAmount() {
        return $this->fee_type == self::FEE_TYPE_AMOUNT;
    }
    public function isFeeTypePercentage() {
        return $this->fee_type == self::FEE_TYPE_PERCENTAGE;
    }
    public function regularBuyerFee($price){
        $fee = $this->isFeeTypePercentage() ? $price * $this->regular_buyer_fee / 100 : $this->regular_buyer_fee;
        return $fee;
    }
    public function extendedBuyerFee($price){
        $fee = $this->isFeeTypePercentage() ? $price * $this->extended_buyer_fee / 100 : $this->extended_buyer_fee;
        return $fee;
    }
    public function getAllowedUploadFileTypes() {
        $array = explode(',', $this->main_file_types);

        if ($this->isFileTypeFileWithVideoPreview()) {
            $array = array_merge($array, ['mp4', 'webp']);
        }

        if ($this->isFileTypeFileWithAudioPreview()) {
            $array = array_merge($array, ['mp3', 'wav']);
        }

        $array = array_merge($array, ['jpeg', 'jpg', 'png']);
        $arr = $array = array_map(function ($value) {return '.' . $value;}, $array);
        return implode(',', $arr);
    }
    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeInactive($query) {
        return $query->where('status', 0);
    }

    public function getLink() {
        return route('products.index', ['category' => $this->slug]);
    }

    public function subCategories() {
        return $this->hasMany(ProductSubCategory::class, 'product_category_id');
    }

    public function categoryOptions() {
        return $this->hasMany(ProductCategoryOption::class);
    }

    public function products() {
        return $this->hasMany(Product::class);
    }

    public static function boot() {
        parent::boot();

        static::saved(function () {
            cache()->forget('mainCategories');
        });

        static::created(function () {
            cache()->forget('mainCategories');
        });

        static::updated(function () {
            cache()->forget('mainCategories');
        });

        static::deleted(function () {
            cache()->forget('mainCategories');
        });
    }

}
