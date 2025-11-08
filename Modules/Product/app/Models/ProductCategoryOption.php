<?php

namespace Modules\Product\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\SortByIdScope;

class ProductCategoryOption extends Model {
    use HasFactory;
    protected static function booted(){
        static::addGlobalScope(new SortByIdScope);
    }

    protected $fillable = [
        'product_category_id',
        'type',
        'name',
        'options',
        'is_required',
        'sort_id',
        'status',
    ];

    protected $casts = [
        'options' => 'object',
    ];
    private const TYPE_SINGLE = 1;
    private const TYPE_MULTIPLE = 2;

    private const NOT_REQUIRED = 0;
    private const REQUIRED = 1;

    public function isSingle() {
        return $this->type == self::TYPE_SINGLE;
    }

    public function isMultiple() {
        return $this->type == self::TYPE_MULTIPLE;
    }

    public function isRequired() {
        return $this->is_required == self::REQUIRED;
    }
    public static function getFileTypeOptions() {
        return [
            self::TYPE_SINGLE => __('Single Select'),
            self::TYPE_MULTIPLE => __('Multi Select'),
        ];
    }
    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeInactive($query) {
        return $query->where('status', 0);
    }
    public function category() {
        return $this->belongsTo(ProductCategory::class,'product_category_id');
    }
}
