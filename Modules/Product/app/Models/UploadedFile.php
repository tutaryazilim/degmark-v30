<?php

namespace Modules\Product\app\Models;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UploadedFile extends Model {
    use HasFactory;

    public function scopeExpired($query) {
        $query->where('expiry_at', '<', Carbon::now());
    }

    public function scopeNotExpired($query) {
        $query->where('expiry_at', '>', Carbon::now());
    }

    public function isImage() {
        $mimeTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        return in_array($this->mime_type, $mimeTypes);
    }

    protected $fillable = [
        'user_id',
        'product_category_id',
        'name',
        'mime_type',
        'extension',
        'size',
        'path',
        'expiry_at',
    ];

    protected $casts = [
        'expiry_at' => 'datetime',
    ];

    public function scopeIsExpired($query) {
        return $query->where('expiry_at', '<', now());
    }

    public function scopeIsNotExpired($query) {
        return $query->where('expiry_at', '>', now());
    }

    public function getShortName() {
        $name = $this->name;
        if (strlen($name) > 40) {
            return substr($name, 0, 20) . ".." . substr($name, -4);
        }
        return $name;
    }
    public function getFileLink() {
        return $this->path;
    }

    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function category() {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}
