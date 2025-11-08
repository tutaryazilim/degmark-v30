<?php

namespace Modules\Subscription\app\Http\Controllers\Admin;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\RedirectHelperTrait;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Modules\Order\app\Models\Order;
use Modules\Subscription\app\Http\Requests\SubscriptionPLanRequest;
use Modules\Subscription\app\Models\SubscriptionHistory;
use Modules\Subscription\app\Models\SubscriptionPlan;

class SubscriptionPlanController extends Controller {
    use RedirectHelperTrait;
    public function index() {
        checkAdminHasPermissionAndThrowException('subscription.management');
        $subscription_plans = SubscriptionPlan::orderBy('serial')->get();
        return view('subscription::admin.subscription_list', compact('subscription_plans'));
    }

    public function create() {
        checkAdminHasPermissionAndThrowException('subscription.management');
        return view('subscription::admin.subscription_create');
    }

    public function store(SubscriptionPLanRequest $request) {
        checkAdminHasPermissionAndThrowException('subscription.management');
        $subscription_plan = SubscriptionPlan::create($request->validated());
        if ($subscription_plan && $request->hasFile('icon')) {
            $file_name = file_upload($request->icon, 'uploads/custom-images/');
            $subscription_plan->icon = $file_name;
            $subscription_plan->save();
        }
        return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.subscription-plan.index');
    }

    public function edit(SubscriptionPlan $subscription_plan) {
        checkAdminHasPermissionAndThrowException('subscription.management');
        return view('subscription::admin.subscription_edit', compact('subscription_plan'));
    }

    public function update(SubscriptionPLanRequest $request, SubscriptionPlan $subscription_plan) {
        checkAdminHasPermissionAndThrowException('subscription.management');
        $validatedData = $request->validated();

        if ($subscription_plan && !empty($request->icon)) {
            $file_name = file_upload($request->icon, 'uploads/custom-images/', $subscription_plan->icon);
            $subscription_plan->icon = $file_name;
            $subscription_plan->save();
        }

        $subscription_plan->update(Arr::except($validatedData, ['icon']));

        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.subscription-plan.index');
    }

    public function destroy(SubscriptionPlan $subscription_plan) {
        checkAdminHasPermissionAndThrowException('subscription.management');
        if ($subscription_plan->icon) {
            if (File::exists(public_path($subscription_plan->icon))) {
                unlink(public_path($subscription_plan->icon));
            }
        }
        $subscription_plan->delete();
        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.subscription-plan.index');

    }

    public function subscription_history() {
        checkAdminHasPermissionAndThrowException('subscription.management');
        $histories = SubscriptionHistory::with('user')->orderBy('id', 'desc')->where('status', 'active')->paginate(30);
        return view('subscription::admin.subscription_history', compact('histories'));
    }
    public function assign_plan() {
        checkAdminHasPermissionAndThrowException('subscription.assign.plan');

        $plans = SubscriptionPlan::active()->notFreePlan()->orderBy('serial')->get();

        $users = User::verify()->active()->unbanned()->onlyAuthor()->get();

        return view('subscription::admin.assign_plan', compact('plans', 'users'));
    }
    public function assign_plan_store(Request $request) {
        checkAdminHasPermissionAndThrowException('subscription.assign.plan');
        $request->validate([
            'user_id' => 'required',
            'plan_id' => 'required',
        ], [
            'user_id.required' => __('User is required'),
            'plan_id.required' => __('Plan is required'),
        ]);

        $plan = SubscriptionPlan::where('id', $request->plan_id)->notFreePlan()->active()->firstOrFail();
        $user = User::findOrFail($request->user_id);

        try {
            DB::beginTransaction();

            $order = new Order();
            $order->user_id = $user->id;
            $order->order_id = substr((string) rand(0, time()), 0, 10);
            $order->subtotal = $plan->plan_price;
            $order->amount_usd = $plan->plan_price;
            $order->paid_amount = $plan->plan_price;
            $order->payment_method = 'Admin Assign';
            $order->payable_currency = session('currency_code','USD');
            $order->payment_status = 'success';
            $order->order_status = 'success';
            $order->order_type = Order::TYPE_SUBSCRIPTION;
            $order->save();

            $subscription_store = new \Modules\Subscription\app\Http\Controllers\PaymentController();
            $history = $subscription_store->saveSubscriptionDetails($plan, $order->id, $user->id);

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

            $notification = __('Assign Successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->back()->with($notification);
        } catch (Exception $e) {
            DB::rollBack();
            info($e->getMessage());
            $notification = __('Something went wrong, please try again');
            $notification = ['message' => $notification, 'alert-type' => 'error'];
            return redirect()->back()->with($notification);
        }
    }
}
