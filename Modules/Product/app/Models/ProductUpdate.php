<?php

namespace Modules\Product\app\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductUpdate extends Model {
    use HasFactory;

    public function scopeWhereReviewerCategories($query, $reviewer) {
        $categoryIds = $reviewer->categories->pluck('id')->toArray();
        return $query->whereIn('category_id', $categoryIds);
    }

    public function isPreviewFileTypeImage() {
        return $this->preview_type == Product::PREVIEW_FILE_TYPE_IMAGE;
    }

    public function isPreviewFileTypeVideo() {
        return $this->preview_type == Product::PREVIEW_FILE_TYPE_VIDEO;
    }

    public function isPreviewFileTypeAudio() {
        return $this->preview_type == Product::PREVIEW_FILE_TYPE_AUDIO;
    }

    protected $fillable = [
        'user_id',
        'product_id',
        'product_category_id',
        'product_sub_category_id',
        'title',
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
    ];

    protected $casts = [
        'options'     => 'array',
        'screenshots' => 'object',
    ];

    protected $with = [
        'category',
        'subCategory',
    ];
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public static function getStatusOptions() {
        return [
            self::STATUS_APPROVED => __('Approved'),
            self::STATUS_REJECTED => __('Rejected'),
        ];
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
    public function getEditLink() {
        return route('admin.update.product.show', $this->id);
    }
    public function getLink() {
        return route('products.show', $this->product->slug);
    }

    public function getThumbnailLink() {
        $image = $this->thumbnail ?? $this->product->thumbnail;
        return asset(Product::PUBLIC_DIR . $image);
    }

    public function getPreviewImageLink() {
        return asset(Product::PUBLIC_DIR . $this->preview_image);
    }

    public function getPreviewVideoLink() {
        return asset(Product::PUBLIC_DIR . $this->preview_video);
    }

    public function getPreviewAudioLink() {
        return asset(Product::PUBLIC_DIR . $this->preview_audio);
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
                $screenshots[] = asset(Product::PUBLIC_DIR . $screenshot);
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
    public function deleteThumbnail() {
        if ($this->thumbnail && File::exists(public_path(Product::PUBLIC_DIR . $this->thumbnail))) {
            unlink(public_path(Product::PUBLIC_DIR . $this->thumbnail));
        }
    }

    public function deletePreviewImage() {
        if ($this->preview_image && File::exists(public_path(Product::PUBLIC_DIR . $this->preview_image))) {
            unlink(public_path(Product::PUBLIC_DIR . $this->preview_image));
        }
    }

    public function deletePreviewVideo() {
        if ($this->preview_video && File::exists(public_path(Product::PUBLIC_DIR . $this->preview_video))) {
            unlink(public_path(Product::PUBLIC_DIR . $this->preview_video));
        }
    }

    public function deletePreviewAudio() {
        if ($this->preview_audio && File::exists(public_path(Product::PUBLIC_DIR . $this->preview_audio))) {
            unlink(public_path(Product::PUBLIC_DIR . $this->preview_audio));
        }
    }
    public function deleteScreenshots() {
        if ($this->screenshots) {
            foreach ($this->screenshots as $screenshot) {
                if ($this->screenshot && File::exists(public_path(Product::PUBLIC_DIR . $screenshot))) {
                    unlink(public_path(Product::PUBLIC_DIR . $screenshot));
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

    public function product() {
        return $this->belongsTo(Product::class);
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
}
