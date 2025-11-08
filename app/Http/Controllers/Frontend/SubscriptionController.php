<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SubscriptionController extends Controller {
    public function index(Request $request) {
        if (cache()->get('setting')?->commission_type != 'subscription') {
            abort(404);
        }
        $user = userAuth();
        $total_uploads = $user?->plan_usage_tracker?->upload_product_limit;
        $already_uploads = $user?->plan_usage_tracker?->used_upload_count;

        $total_featured = array_sum(array_values($user?->plan_usage_tracker?->featured_product_limit ?? []));
        $already_featured = array_sum(array_values($user?->plan_usage_tracker?->used_featured_count ?? []));

        $histories = $user->subscription_histories()->orderBy('id', 'desc')->where('status', 'active')->paginate(5);
        return view('frontend.profile.subscription.index', compact('histories', 'total_uploads', 'already_uploads', 'total_featured', 'already_featured'));
    }
    public function set_feature() {
        if (cache()->get('setting')?->commission_type != 'subscription') {
            abort(404);
        }
        $user = userAuth();

        $total = $user?->plan_usage_tracker?->featured_product_limit;
        $used = $user?->plan_usage_tracker?->used_featured_count;

        $available = [];

        foreach ($total as $key => $value) {
            if ($value <= 0) {
                continue;
            }
            $available[$key] = $value - ($used[$key] ?? 0);
        }

        $total_featured = array_sum(array_values($total));
        $already_featured = array_sum(array_values($used));

        $products = $user->products()->approved()->get(['slug', 'title']);

        return view('frontend.profile.subscription.set-feature', compact('total_featured', 'already_featured', 'products', 'available'));
    }
    public function set_feature_store(Request $request) {
        if (cache()->get('setting')?->commission_type != 'subscription') {
            abort(404);
        }
        $request->validate([
            'product_slug' => 'required|exists:products,slug',
            'days'         => 'required|numeric',
        ], [
            'product_slug.required' => __('The product is required.'),
            'product_slug.exists'   => __('The selected product is invalid.'),
            'days.required'         => __('The days is required.'),
            'days.numeric'          => __('The days is must be numeric.'),
        ]);

        $user = userAuth();

        $product = $user->products()->whereSlug($request->product_slug)->approved()->firstOrFail();

        $used = $user?->plan_usage_tracker?->used_featured_count;

        $total_featured = array_sum(array_values($user?->plan_usage_tracker?->featured_product_limit));
        $already_featured = array_sum(array_values($used));

        if ($already_featured >= $total_featured) {
            return back()->with(['message' => __('You have already used all your featured product slots.'), 'alert-type' => 'error']);
        }
        $timezone = cache()->get('setting')?->timezone ?? config('app.timezone');
        $days = $request->days;
        $now = now()->timezone($timezone);
        $featured_date = $now->copy()->addDays($days);

        if ($product->is_featured && (!is_null($product->is_featured_at) && $now < $product->is_featured_at)) {
            return back()->with(['message' => __('This product is already featured.'), 'alert-type' => 'error']);
        }
        $product->update(['is_featured' => true, 'is_featured_at' => $featured_date]);

        $used[$days] = ($used[$days] ?? 0) + 1;
        $user?->plan_usage_tracker?->update(['used_featured_count' => $used]);

        return back()->with(['message' => __('Product featured successfully.'), 'alert-type' => 'success']);
    }
}
