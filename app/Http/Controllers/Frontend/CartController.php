<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\OrderStatus;
use App\Models\ShoppingCart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Coupon\app\Models\Coupon;
use Modules\Product\app\Models\Product;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller {
    public function index() {
        $this->clearCouponIfCartEmpty();
        return view('frontend.pages.carts');
    }

    public function addToCart(Request $request, string $slug) {
        if (!auth()->check()) {
            session(['url.intended' => url()->previous()]);
            return response()->json(['message' => __('Please login first!')], 401);
        }

        $validator = Validator::make($request->all(), [
            'price_type' => 'required|in:' . implode(',', array_keys(ShoppingCart::getPriceTypes())),
        ], [
            'price_type.required' => __('Price Type is required'),
            'price_type.in'       => __('Invalid Price Type selected'),
        ]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }
        $product = Product::whereSlug($slug)->approved()->first();

        if (!$product) {
            return response()->json(['success' => false, 'message' => __('Not Found!')]);
        }
        $user = userAuth();
        if ($this->isOwnProduct($user, $product)) {
            return response()->json(['success' => false, 'message' => __('You can not add to cart your own product!')]);
        }
        if ($this->hasProductInPurchased($user, $product)) {
            return response()->json(['success' => false, 'message' => __('Already purchased')]);
        }
        $user->carts()->updateOrCreate(['product_id' => $product->id],['price_type' => $request?->price_type]);
        return response()->json(['success' => true, 'message' => __('Added to cart successfully!'), 'count' => $user->cartCount]);
    }
    public function removeFromCart(string $slug) {
        $user = userAuth();
        $product = Product::whereSlug($slug)->value('id');
    
        if (!$product || !$user->carts()->where('product_id', $product)->exists()) {
            return response()->json(['success' => false, 'message' => __('Not Found!')]);
        }
    
        $user->carts()->where('product_id', $product)->delete();
    
        return response()->json([
            'success' => true,
            'count'   => $user?->cart_total,
            'content' => view('frontend.pages.inc.cart-card')->render(),
            'message' => __('Product removed from cart!')
        ]);
    }
    private function isOwnProduct($user, $product) {
        return $product->user_id == $user->id;
    }

    private function hasProductInPurchased($user, $product) {
        return $user->order_items()->where('product_id', $product->id)->whereRelation('order','payment_status',OrderStatus::COMPLETED)->exists();
    }

    public function apply_coupon(Request $request) {
        $validator = Validator::make($request->all(), ['coupon' => 'required'], ['coupon.required' => __('Coupon is required')]);
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }

        $coupon = Coupon::where(['coupon_code' => $request?->coupon, 'status' => 'active'])->where('start_date', '<=', now())->where('expired_date', '>=', now())->first();
        
        $sub_total = totalAmount()->total;

        if (!$coupon) {
            return response()->json(['success' => false, 'message' => __('Invalid coupon')]);
        }
        if ($sub_total < $coupon?->min_price) {
            return response()->json(['success' => false, 'message' => __('Minimum cart amount not met.')]);
        }

        if ($coupon->expired_date < date('Y-m-d')) {
            return response()->json(['success' => false, 'message' => __('Coupon already expired')]);
        }

        session()->put([
            'coupon_code'      => $coupon?->coupon_code,
            'coupon_min_price' => $coupon?->min_price,
            'discount_type'    => $coupon?->discount_type,
            'discount'         => $coupon?->discount,
        ]);

        $user = userAuth();
        $this->clearCouponIfCartEmpty();


        return response()->json([
            'success' => true,
            'count'   => $user?->cart_total,
            'content' => view('frontend.pages.inc.cart-card')->render(),
            'message' => __('Coupon applied successful')
        ]);
    }

    private function clearCouponIfCartEmpty():void {
        $user = userAuth();
        $cartSubtotal = $user?->cart_total;
        $minPrice = session()->get('coupon_min_price', 0);

        if ($user?->cart_count == 0 || $cartSubtotal < $minPrice) {
            session()->forget(['coupon_code', 'discount_type', 'discount', 'coupon_min_price', 'shipping_method_id', 'delivery_charge']);
        }
    }
    public function checkout() {
        $user = userAuth();
        if ($user?->cart_count == 0) {
            return redirect()->route('products.index');
        }

        $totalAmount = totalAmount();

        $paymentService = app(\Modules\BasicPayment\app\Services\PaymentMethodService::class);
        $activeGateways = $paymentService->getActiveGatewaysWithDetails();
        return view('frontend.pages.checkout',compact('paymentService','activeGateways'));
    }
}
