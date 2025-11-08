<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Order\app\Models\OrderItem;
use Modules\PaymentWithdraw\app\Models\WithdrawMethod;
use Modules\PaymentWithdraw\app\Models\WithdrawRequest;

class UserPayoutController extends Controller {
    public function payouts(Request $request) {
        $user = userAuth();
        $withdraws = WithdrawRequest::where('user_id', $user->id)->latest()->paginate(5);

        $current_balance = $user->wallet_balance;
        $total_sale = OrderItem::whereHas('order', function ($q) {
            $q->where('payment_status', OrderStatus::COMPLETED);
        })->whereHas('product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();
        $total_withdraw = WithdrawRequest::where('user_id', $user->id)->active()->sum('total_amount');

        return view('frontend.profile.payouts.index', compact('withdraws','total_sale', 'total_withdraw', 'current_balance'));
    }
    public function create_payout() {
        $user = userAuth();
        $methods = WithdrawMethod::active()->get();

        $current_balance = $user->wallet_balance;
        $total_sale = OrderItem::whereHas('order', function ($q) {
            $q->where('payment_status', OrderStatus::COMPLETED);
        })->whereHas('product', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();
        $total_withdraw = WithdrawRequest::where('user_id', $user->id)->active()->sum('total_amount');

        return view('frontend.profile.payouts.request', compact('methods', 'total_sale', 'total_withdraw', 'current_balance'));
    }
    public function getWithDrawAccountInfo($id) {
        $method = WithdrawMethod::find($id);
        return view('frontend.profile.payouts.withdraw-method-info', compact('method'));
    }
    public function store(Request $request) {
        $user = userAuth();
        if(WithdrawRequest::where('user_id', $user->id)->pending()->exists()){
            return back()->with(['message' => __('You already have a pending withdrawal request.'), 'alert-type' => 'error']);
        }

        $rules = [
            'withdraw_method_id' => 'required',
            'amount'             => 'required|numeric',
            'account_info'       => 'required',
        ];

        $customMessages = [
            'withdraw_method_id.required' => __('Payment Method filed is required'),
            'amount.required'             => __('Withdraw amount filed is required'),
            'amount.numeric'              => __('Please provide valid numeric number'),
            'account_info.required'       => __('Account filed is required'),
        ];

        $request->validate($rules, $customMessages);
        $current_balance = $user->wallet_balance;

        if ($current_balance < ($request?->amount ?? 0)) {
            return back()->with(['message' => __('Insufficient wallet balance for this request.'), 'alert-type' => 'error']);
        }

        $method = WithdrawMethod::whereId($request?->withdraw_method_id)->first();
        if ($request->amount >= $method->min_amount && $request->amount <= $method->max_amount) {
            $widthdraw = new WithdrawRequest();
            $widthdraw->user_id = $user?->id;
            $widthdraw->withdraw_method_id = $request?->withdraw_method_id;
            $widthdraw->current_balance = $current_balance;
            $widthdraw->total_amount = $request?->amount;
            $withdraw_request = $request?->amount;
            $withdraw_amount = ($method?->withdraw_charge / 100) * $withdraw_request;
            $widthdraw->withdraw_amount = $request?->amount - $withdraw_amount;
            $widthdraw->withdraw_charge = $method?->withdraw_charge;
            $widthdraw->account_info = $request?->account_info;
            $widthdraw->save();

            $notification = ['message' => __('Withdraw request sent successfully, please wait for admin approval'), 'alert-type' => 'success'];
            return to_route('payouts')->with($notification);

        } else {
            $notification = ['message' => __('Your amount range is not available'), 'alert-type' => 'error'];
            return back()->with($notification);
        }
    }
}
