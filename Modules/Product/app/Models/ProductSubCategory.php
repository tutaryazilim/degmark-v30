<?php

namespace Modules\Product\app\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Scopes\SortByIdScope;

class ProductSubCategory extends Model {
    use HasFactory;
    protected static function booted(){
        static::addGlobalScope(new SortByIdScope);
    }
    protected $fillable = [
        'name',
        'slug',
        'seo_title',
        'seo_description',
        'product_category_id',
        'views',
        'sort_id',
        'status',
    ];
    public function scopeActive($query) {
        return $query->where('status', 1);
    }

    public function scopeInactive($query) {
        return $query->where('status', 0);
    }
    
    public function getLink() {
        return route('products.index', ['sub_category'=> $this->slug]);
    }
    public function category() {
        return $this->belongsTo(ProductCategory::class,'product_category_id');
    }
    public function products() {
        return $this->hasMany(Product::class);
    }
}
