<?php

namespace Modules\Product\app\Models;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductHistory extends Model {
    use HasFactory;
    public const TITLE_SUBMISSION = "Submission";
    public const TITLE_TRUST_SUBMISSION = "Trust Submission";
    public const TITLE_SUBMISSION_APPROVED = "Submission Approved";
    public const TITLE_RESUBMISSION = "Resubmission";
    public const TITLE_RESUBMISSION_APPROVED = "Resubmission Approved";
    public const TITLE_SOFT_REJECTION = "Soft Rejection";
    public const TITLE_HARD_REJECTION = "Hard Rejection";

    public const TITLE_UPDATE_SUBMISSION = "Update Submission";
    public const TITLE_TRUST_UPDATE = "Trust Update";
    public const TITLE_UPDATE_APPROVED = "Update Approved";
    public const TITLE_UPDATE_REJECTED = "Update Rejected";

    protected $fillable = [
        'user_id',
        'admin_id',
        'product_id',
        'title',
        'body',
        'status',
    ];

    protected $with = [
        'author',
        'admin',
    ];
    public function author() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin() {
        return $this->belongsTo(Admin::class,'admin_id');
    }

    public function product() {
        return $this->belongsTo(Product::class,'product_id');
    }

}
