<?php

namespace Modules\PaymentWithdraw\app\Models;

use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WithdrawRequest extends Model {
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = ['user_id', 'withdraw_method_id', 'current_balance','total_amount', 'withdraw_amount', 'withdraw_charge', 'account_info', 'status', 'approved_date'];

    public function user() {
        return $this->belongsTo(User::class)->select('id', 'name', 'email', 'image', 'wallet_balance');
    }
    public function withdraw_method() {
        return $this->belongsTo(WithdrawMethod::class);
    }
    public function scopeActive($query) {
        return $query->where('status', 'approved');
    }
    public function scopePending($query) {
        return $query->where('status', 'pending');
    }
}
