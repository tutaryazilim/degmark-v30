<?php

declare (strict_types = 1);

namespace Modules\Subscription\app\Http\Controllers;

use Exception;
use Illuminate\Support\Carbon;
use App\Traits\GlobalMailTrait;
use Illuminate\Support\Facades\DB;
use Modules\Order\app\Models\Order;
use App\Http\Controllers\Controller;
use App\Traits\GetGlobalInformationTrait;
use Modules\Subscription\app\Models\SubscriptionPlan;
use Modules\Subscription\app\Models\SubscriptionHistory;

class PaymentController extends Controller {
    use GetGlobalInformationTrait, GlobalMailTrait;

    public function index($id) {
        if (cache()->get('setting')?->commission_type != 'subscription') {
            abort(404);
        }
        $user = userAuth();
        $subscription_plan = SubscriptionPlan::where('id', $id)->active()->firstOrFail();

        if ($subscription_plan->isFreePlan()) {
            return redirect()->back()->with(['alert-type' => 'warning', 'message' => __('The subscription plan price must be greater than zero.')]);
        }

        $paymentService = app(\Modules\BasicPayment\app\Services\PaymentMethodService::class);
        $activeGateways = $paymentService->getActiveGatewaysWithDetails();
        return view('subscription::payment', compact('subscription_plan', 'paymentService', 'activeGateways'));
    }

    public function saveSubscriptionDetails($subscription_plan, $order_id, $user_id) {
        $purchase = new SubscriptionHistory;
        $purchase->user_id = $user_id;
        $purchase->order_id = $order_id;
        $purchase->subscription_plan_id = $subscription_plan->id;
        $purchase->plan_name = $subscription_plan->plan_name;
        $purchase->plan_price = $subscription_plan->plan_price;
        $purchase->upload_products = $subscription_plan->upload_products;
        $purchase->featured_product_limit = $subscription_plan->featured_product_limit;
        $purchase->feature_duration_days = $subscription_plan->feature_duration_days;

        $purchase->save();

        return $purchase;
    }

    public function freePlan($id) {
        if (cache()->get('setting')?->commission_type != 'subscription') {
            abort(404);
        }
        $user = userAuth();
        $subscription_plan = SubscriptionPlan::where('id', $id)->freePlan()->active()->firstOrFail();

        if ($subscription_plan->hasAlreadyReceivedFreePlan()) {
            return redirect()->back()->with(['alert-type' => 'warning', 'message' => __('You are not eligible to claim this free plan again.')]);
        }
        try {
            DB::beginTransaction();

            $order = new Order();
            $order->user_id = $user->id;
            $order->order_id = substr((string) rand(0, time()), 0, 10);
            $order->amount_usd = 0;
            $order->paid_amount = 0;
            $order->payment_method = 'Free';
            $order->payment_status = 'success';
            $order->order_status = 'success';
            $order->order_type = Order::TYPE_SUBSCRIPTION;
            $order->save();

            $history = $this->saveSubscriptionDetails($subscription_plan, $order->id, $user->id);

            $history = $order->subscription_plan;
            $history->payment_status = 'success';
            $history->status = 'active';
            $history->save();

            update_plan_usage_tracker($user, $history->upload_products, $history->feature_duration_days, $history->featured_product_limit);

            DB::commit();

            try {
                $str_replace = [
                    'name'           => $user->name,
                    'order_id'       => $order->order_id,
                    'paid_amount'    => 'Free Plan',
                    'payment_method' => $order->payment_method,
                ];
                [$subject, $message] = $this->fetchEmailTemplate('order_completed', $str_replace);
                $this->sendMail($user->email, $subject, $message);
            } catch (Exception $e) {
                info($e->getMessage());
            }
            $notification = __('Order Successfully Created.');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return to_route('order-success')->with($notification);
        } catch (Exception $e) {
            DB::rollBack();
            info($e->getMessage());
            $notification = __('Order failed, please try again');
        $notification = ['message' => $notification, 'alert-type' => 'error'];
        return redirect()->route('order-failed')->with($notification);
        }
    }
}
