<?php

namespace Modules\Kyc\app\Models;

use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KycVerification extends Model {
    use HasFactory;

    public const STATUS_PENDING = 1;
    public const STATUS_APPROVED = 2;
    public const STATUS_REJECTED = 3;

    public const NATIONAL_ID = 'national_id';
    public const PASSPORT = 'passport';

    protected static function boot() {
        parent::boot();

        static::deleted(function ($kycVerification) {
            foreach ($kycVerification->documents as $key => $document) {
                if ($document && file_exists(public_path($document))) {
                    unlink(public_path($document));
                }
            }
        });
    }

    public function scopePending($query) {
        $query->where('status', self::STATUS_PENDING);
    }

    public function isPending() {
        return $this->status == self::STATUS_PENDING;
    }

    public function scopeApproved($query) {
        $query->where('status', self::STATUS_APPROVED);
    }

    public function isApproved() {
        return $this->status == self::STATUS_APPROVED;
    }

    public function scopeRejected($query) {
        $query->where('status', self::STATUS_REJECTED);
    }

    public function isRejected() {
        return $this->status == self::STATUS_REJECTED;
    }

    public function isNationalIdDocument() {
        return $this->document_type == self::NATIONAL_ID;
    }

    public function isPassportDocument() {
        return $this->document_type == self::PASSPORT;
    }

    protected $fillable = [
        'user_id',
        'document_type',
        'document_number',
        'documents',
        'status',
        'rejection_reason',
    ];

    protected $casts = [
        'documents' => 'array',
    ];

    public static function getVerificationTypes() {
        return [
            self::NATIONAL_ID => __('National ID'),
            self::PASSPORT    => __('Passport'),
        ];
    }

    public function getIdType() {
        return self::getVerificationTypes()[$this->document_type];
    }

    public static function getStatusOptions() {
        return [
            self::STATUS_PENDING  => __('Pending'),
            self::STATUS_APPROVED => __('Approved'),
            self::STATUS_REJECTED => __('Rejected'),
        ];
    }

    public function getStatusName() {
        return self::getStatusOptions()[$this->status];
    }
    public static function getStatusColors() {
        return [
            self::STATUS_PENDING  => 'warning',
            self::STATUS_APPROVED => 'success',
            self::STATUS_REJECTED => 'danger',
        ];
    }
    public function getStatusColor() {
        return self::getStatusColors()[$this->status];
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function deleteDocuments() {
        if ($this->documents) {
            try {
                foreach ($this->documents as $key => $document) {
                    if ($document && File::exists(storage_path("app/public/uploads/{$document}"))) {
                        File::delete(storage_path("app/public/uploads/{$document}"));
                    }
                }
            } catch (\Exception $e) {
                info($e->getMessage());
            }
        }
    }
}
