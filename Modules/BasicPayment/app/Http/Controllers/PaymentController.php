<?php

namespace Modules\BasicPayment\app\Http\Controllers;

use Closure;
use Exception;
use App\Models\User;
use Razorpay\Api\Api;
use Illuminate\Support\Str;
use App\Models\ShoppingCart;
use Illuminate\Http\Request;
use App\Traits\GlobalMailTrait;
use Illuminate\Support\Facades\DB;
use Modules\Order\app\Models\Order;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;
use Modules\Coupon\app\Models\Coupon;
use Illuminate\Support\Facades\Session;
use Modules\Order\app\Models\OrderItem;
use App\Traits\GetGlobalInformationTrait;
use Modules\Coupon\app\Models\CouponHistory;
use Modules\Subscription\app\Models\SubscriptionPlan;
use Modules\BasicPayment\app\Http\Requests\BankInformationRequest;
use Modules\BasicPayment\app\Http\Controllers\FrontPaymentController;
use Modules\BasicPayment\app\Enums\BasicPaymentSupportedCurrencyListEnum;

class PaymentController extends Controller {
    use GetGlobalInformationTrait, GlobalMailTrait;
    private $paymentService;
    public function __construct() {
        $this->paymentService = app(\Modules\BasicPayment\app\Services\PaymentMethodService::class);
        $this->middleware(function (Request $request, Closure $next) {
            if (session()->has('order') || Route::is('payment') || Route::is('place.order')) {
                return $next($request);
            }
            return redirect()->back()->with(['message' => __('Not Found!'), 'alert-type' => 'error']);
        });
    }
    public function placeOrder(Request $request, $method) {
        $user = userAuth();

        $subscription = false;
        if ($subscription_id = $request->query('subscription')) {
            $subscription_plan = SubscriptionPlan::where('id', $subscription_id)->active()->first();

            $subscription = (bool) $subscription_plan;
        }

        $cart_count = $user?->cart_count;
        if ($cart_count == 0 && !$subscription) {
            $this->paymentService->removeSessions();
            return response()->json(['status' => false, 'message' => __('Cart is empty')]);
        }

        $activeGateways = array_keys($this->paymentService->getActiveGatewaysWithDetails());
        if (!in_array($method, $activeGateways)) {
            return response()->json(['status' => false, 'message' => __('The selected payment method is invalid.')]);
        }
        if (!$this->paymentService->isCurrencySupported($method)) {
            $supportedCurrencies = $this->paymentService->getSupportedCurrencies($method);
            return response()->json(['status' => false, 'message' => __('You are trying to use unsupported currency'), 'supportCurrency' => sprintf(
                '%s %s: %s',
                strtoupper($method),
                __('supports only the following currencies'),
                implode(', ', $supportedCurrencies)
            )]);
        }

        try {
            if ($subscription) {
                $totalAmount = $subscription_plan->plan_price;
                $sub_total = $totalAmount;
                $discount = 0;
                $payable_amount = $totalAmount;

                $order_type = Order::TYPE_SUBSCRIPTION;
                $cart_count = 1;
            } else {
                $totalAmount = totalAmount();
                $sub_total = $totalAmount?->subtotal;
                $discount = $totalAmount?->discount;
                $payable_amount = $totalAmount?->total;

                $order_type = Order::TYPE_PRODUCT;
            }

            $calculatePayableCharge = $this->paymentService->getPayableAmount($method, $payable_amount);

            DB::beginTransaction();

            $paid_amount = $calculatePayableCharge?->payable_amount + $calculatePayableCharge?->gateway_charge;

            if (in_array($method, ['Razorpay', 'Stripe'])) {
                $allCurrencyCodes = BasicPaymentSupportedCurrencyListEnum::getStripeSupportedCurrencies();

                if (in_array(Str::upper($calculatePayableCharge?->currency_code), $allCurrencyCodes['non_zero_currency_codes'])) {
                    $paid_amount = $paid_amount;
                } elseif (in_array(Str::upper($calculatePayableCharge?->currency_code), $allCurrencyCodes['three_digit_currency_codes'])) {
                    $paid_amount = (int) rtrim(strval($paid_amount), '0');
                } else {
                    $paid_amount = floatval($paid_amount / 100);
                }
            }
            $order = new Order();
            $order->user_id = $user->id;
            $order->order_id = substr((string) rand(0, time()), 0, 10);
            $order->cart_qty = $cart_count;

            $order->subtotal_usd = $sub_total;
            $order->discount_usd = $discount;
            $order->amount_usd = $payable_amount;

            $order->discount = currency($discount, false);
            $order->subtotal = currency($sub_total, false);
            $order->paid_amount = $paid_amount;

            $order->conversion_rate = Session::get('currency_rate', 1);
            $order->gateway_charge = $calculatePayableCharge?->gateway_charge;
            $order->payable_with_charge = $calculatePayableCharge?->payable_with_charge;
            $order->payable_currency = $calculatePayableCharge?->currency_code;

            $order->payment_method = $method;
            $order->order_status = 'draft';
            $order->order_type = $order_type;
            $order->save();

            if ($subscription) {
                $subscription_store = new \Modules\Subscription\app\Http\Controllers\PaymentController();
                $subscription_store->saveSubscriptionDetails($subscription_plan,$order->id,$user->id);
            } else {
                $carts = $user?->carts()->with(['product' => function ($query) {
                    $query->select('id', 'user_id', 'product_category_id', 'title', 'slug', 'thumbnail', 'regular_price', 'extended_price')->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'author:id,name']);
                }])->get();

                foreach ($carts as $cart) {
                    $type_regular = $cart?->price_type == ShoppingCart::PRICE_TYPE_REGULAR;

                    $price = $type_regular ? $cart?->product?->regular_price : $cart?->product?->extended_price;

                    $buyer_fee = 0;
                    if(cache()->get('setting')?->commission_type != 'subscription'){
                        $buyer_fee = $type_regular ? $cart?->product?->category?->regularBuyerFee($price) : $cart?->product?->category?->regularBuyerFee($price);
                    }
                    $total = $type_regular ? $cart?->product?->getRegularPrice() : $cart?->product?->getExtendedPrice();

                    $orderProduct = new OrderItem();
                    $orderProduct->user_id = $order->user_id;
                    $orderProduct->order_id = $order->id;
                    $orderProduct->product_id = $cart?->product?->id;
                    $orderProduct->price_type = $cart?->price_type;
                    $orderProduct->price = $price;
                    $orderProduct->buyer_fee = $buyer_fee;
                    $orderProduct->total = $total;

                    $orderProduct->save();
                }

                $json_module_data = file_get_contents(base_path('modules_statuses.json'));
                $module_status = json_decode($json_module_data);

                if ($module_status->Coupon) {
                    if (session()->get('coupon_code') && session()->get('discount')) {

                        $coupon = Coupon::where(['coupon_code' => session()->get('coupon_code')])->first();

                        if ($coupon) {
                            $history = new CouponHistory();
                            $history->user_id = $user->id;
                            $history->author_id = $coupon->author_id;
                            $history->coupon_code = $coupon->coupon_code;
                            $history->coupon_id = $coupon->id;
                            $history->discount_amount = $discount;
                            $history->save();

                        }
                        session()->forget(
                            [
                                'coupon_code',
                                'discount_type',
                                'discount',
                                'coupon_min_price',
                            ]);
                    }
                }
                $user?->carts()->delete();
            }

            DB::commit();

            try {
                $str_replace = [
                    'name'           => $user->name,
                    'order_id'       => $order->order_id,
                    'paid_amount'    => $order->paid_amount . ' ' . $order->payable_currency,
                    'payment_method' => $order->payment_method,
                ];
                [$subject, $message] = $this->fetchEmailTemplate('order_completed', $str_replace);
                $this->sendMail($user->email, $subject, $message);
            } catch (Exception $e) {
                info($e->getMessage());
            }

            return response()->json(['success' => true, 'message' => __('Order Successfully Created.'), 'order_id' => $order?->order_id]);
        } catch (Exception $e) {
            DB::rollBack();
            info($e->getMessage());
            return response()->json(['status' => false, 'message' => __('Payment Failed')]);
        }

    }
    public function index() {
        $order_id = request('order_id', null);
        $user = userAuth();

        $order = $user?->orders()->draft()->where('order_id', $order_id)->first();

        if (!$order) {
            $notification = [
                'message'    => __('Payment failed, please try again'),
                'alert-type' => 'error',
            ];
            return redirect()->route('order-failed')->with($notification);
        }
        $paymentMethod = $order->payment_method;
        if (!$this->paymentService->isActive($paymentMethod)) {
            $notification = [
                'message'    => __('The selected payment method is now inactive.'),
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($notification);
        }

        $calculatePayableCharge = $this->paymentService->getPayableAmount($paymentMethod, $order?->amount_usd, $order?->payable_currency);

        Session::put('order', $order);
        Session::put('payable_currency', $order?->payable_currency);
        Session::put('paid_amount', $calculatePayableCharge?->payable_with_charge);

        $paymentService = $this->paymentService;
        $view = $this->paymentService->getBladeView($paymentMethod);
        return view($view, compact('order', 'paymentService', 'paymentMethod', 'user'));
    }
    public function payment_success() {
        $order = session()->get('order');
        $after_success_transaction = session()->get('after_success_transaction', null);
        $payment_details = session()->get('payment_details', null);
        $paid_amount = session()->get('paid_amount', $order->paid_amount);
        $payable_with_charge = session()->get('payable_with_charge', $order->payable_with_charge);
        $gateway_charge = session()->get('gateway_charge', $order->gateway_charge);
        $payable_currency = session()->get('payable_currency');

        try {
            DB::beginTransaction();
            $isBank = $order->payment_method == $this->paymentService::BANK_PAYMENT;

            $status = $isBank ? 'pending' : 'success';
            $payment_details = $isBank ? $payment_details : json_encode($payment_details);

            $order->gateway_charge = $gateway_charge;
            $order->payable_with_charge = $payable_with_charge;
            $order->paid_amount = $paid_amount;
            $order->payable_currency = $payable_currency;

            $order->transaction_id = $after_success_transaction;
            $order->payment_status = $status;
            $order->order_status = $status;
            $order->payment_details = $payment_details;
            $order->save();

            if($order->order_type == 2 && $status == 'success'){
                $history = $order->subscription_plan;
                $history->payment_status = $status;
                $history->status = 'active';
                $history->save();

                $user = userAuth();
                update_plan_usage_tracker($user, $history->upload_products, $history->feature_duration_days, $history->featured_product_limit);
                
            }else{
                $order_items = $order->order_items()->with('product.author')->get();

                foreach ($order_items as $item) {
                    User::where('id', $item?->product?->author?->id)->increment('wallet_balance', $item?->price);
                }
            }

            DB::commit();

            try {
                $user = userAuth();
                $str_replace = [
                    'name'           => $user->name,
                    'order_id'       => $order->order_id,
                    'paid_amount'    => $order->paid_amount . ' ' . $order->payable_currency,
                    'payment_status' => $order->payment_status,
                ];
                [$subject, $message] = $this->fetchEmailTemplate('payment_status', $str_replace);
                $this->sendMail($user->email, $subject, $message);
            } catch (Exception $e) {
                info($e->getMessage());
            }

            $this->paymentService->removeSessions();

            $notification = __('Order Successfully Created.');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return to_route('order-success')->with($notification);
        } catch (Exception $e) {
            DB::rollback();
            info($e->getMessage());
            $notification = __('Payment failed, please try again');
            $notification = ['message' => $notification, 'alert-type' => 'error'];

            return redirect()->route('order-failed')->with($notification);
        }
    }

    public function payment_failed() {
        $this->paymentService->removeSessions();
        $notification = __('Payment failed, please try again');
        $notification = ['message' => $notification, 'alert-type' => 'error'];
        return redirect()->route('order-failed')->with($notification);
    }
    public function pay_via_bank(BankInformationRequest $request) {
        $bankDetails = json_encode($request->only(['bank_name', 'account_number', 'routing_number', 'branch', 'transaction']));

        $allPayments = Order::whereNotNull('payment_details')->get();

        foreach ($allPayments as $payment) {
            $paymentDetailsJson = json_decode($payment->payment_details, true);

            if (isset($paymentDetailsJson['account_number']) && $paymentDetailsJson['account_number'] == $request->account_number) {
                if (isset($paymentDetailsJson['transaction']) && $paymentDetailsJson['transaction'] == $request->transaction) {
                    $notification = __('Payment failed, transaction already exist');
                    $notification = ['message' => $notification, 'alert-type' => 'error'];

                    return redirect()->back()->with($notification);
                }
            }
        }
        Session::put('after_success_transaction', $request->transaction);
        Session::put('payment_details', $bankDetails);

        return $this->payment_success();
    }
    public function pay_via_paypal() {
        $basic_payment = $this->get_basic_payment_info();
        $paypal_credentials = (object) [
            'paypal_client_id'    => $basic_payment->paypal_client_id,
            'paypal_secret_key'   => $basic_payment->paypal_secret_key,
            'paypal_account_mode' => $basic_payment->paypal_account_mode,
        ];

        $after_success_url = route('payment-success');
        $after_failed_url = route('payment-failed');

        $paypal_payment = new FrontPaymentController();

        return $paypal_payment->pay_with_paypal($paypal_credentials, $after_success_url, $after_failed_url);
    }
    public function pay_via_stripe() {
        $basic_payment = $this->get_basic_payment_info();

        // Set your Stripe API secret key
        \Stripe\Stripe::setApiKey($basic_payment?->stripe_secret);

        $after_failed_url = route('payment-failed');

        session()->put('after_failed_url', $after_failed_url);

        $payable_currency = session()->get('payable_currency');
        $paid_amount = session()->get('paid_amount');

        $allCurrencyCodes = $this->paymentService->getSupportedCurrencies($this->paymentService::STRIPE);

        if (in_array(Str::upper($payable_currency), $allCurrencyCodes['non_zero_currency_codes'])) {
            $payable_with_charge = $paid_amount;
        } elseif (in_array(Str::upper($payable_currency), $allCurrencyCodes['three_digit_currency_codes'])) {
            $convertedCharge = (string) $paid_amount . '0';
            $payable_with_charge = (int) $convertedCharge;
        } else {
            $payable_with_charge = (int) ($paid_amount * 100);
        }

        // Create a checkout session
        $checkoutSession = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items'           => [[
                'price_data' => [
                    'currency'     => $payable_currency,
                    'unit_amount'  => $payable_with_charge,
                    'product_data' => [
                        'name' => cache()->get('setting')->app_name,
                    ],
                ],
                'quantity'   => 1,
            ]],
            'mode'                 => 'payment',
            'success_url'          => url('/pay-via-stripe') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url'           => $after_failed_url,
        ]);

        // Redirect to the checkout session URL
        return redirect()->away($checkoutSession->url);

    }
    public function stripe_success(Request $request) {
        $after_success_url = route('payment-success');
        $basic_payment = $this->get_basic_payment_info();

        // Assuming the Checkout Session ID is passed as a query parameter
        $session_id = $request->query('session_id');
        if ($session_id) {
            \Stripe\Stripe::setApiKey($basic_payment->stripe_secret);

            $session = \Stripe\Checkout\Session::retrieve($session_id);

            $paymentDetails = [
                'transaction_id' => $session->payment_intent,
                'amount'         => $session->amount_total,
                'currency'       => $session->currency,
                'payment_status' => $session->payment_status,
                'created'        => $session->created,
            ];
            session()->put('after_success_url', $after_success_url);
            session()->put('after_success_transaction', $session->payment_intent);
            session()->put('payment_details', $paymentDetails);

            return redirect($after_success_url);
        }

        $after_failed_url = session()->get('after_failed_url');
        return redirect($after_failed_url);
    }
    public function pay_via_razorpay(Request $request) {
        $payment_setting = $this->get_basic_payment_info();

        $after_success_url = route('payment-success');
        $after_failed_url = route('payment-failed');

        $razorpay_credentials = (object) [
            'razorpay_key'    => $payment_setting->razorpay_key,
            'razorpay_secret' => $payment_setting->razorpay_secret,
        ];

        return $this->pay_with_razorpay($request, $razorpay_credentials, $request->payable_amount, $after_success_url, $after_failed_url);

    }
    public function pay_with_razorpay(Request $request, $razorpay_credentials, $payable_amount, $after_success_url, $after_failed_url) {
        $input = $request->all();
        $api = new Api($razorpay_credentials->razorpay_key, $razorpay_credentials->razorpay_secret);
        $payment = $api->payment->fetch($input['razorpay_payment_id']);
        if (count($input) && !empty($input['razorpay_payment_id'])) {
            try {
                $response = $api->payment->fetch($input['razorpay_payment_id'])->capture(['amount' => $payment['amount']]);

                $paymentDetails = [
                    'transaction_id' => $response->id,
                    'amount'         => $response->amount,
                    'currency'       => $response->currency,
                    'fee'            => $response->fee,
                    'description'    => $response->description,
                    'payment_method' => $response->method,
                    'status'         => $response->status,
                ];

                Session::put('after_success_url', $after_success_url);
                Session::put('after_failed_url', $after_failed_url);
                Session::put('after_success_transaction', $response->id);
                Session::put('payment_details', $paymentDetails);

                return redirect($after_success_url);

            } catch (Exception $e) {
                info($e->getMessage());
                return redirect($after_failed_url);
            }
        } else {
            return redirect($after_failed_url);
        }

    }
    public function flutterwave_payment(Request $request) {
        $payment_setting = $this->get_basic_payment_info();
        $curl = curl_init();
        $tnx_id = $request->tnx_id;
        $url = "https://api.flutterwave.com/v3/transactions/$tnx_id/verify";
        $token = $payment_setting?->flutterwave_secret_key;
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_TIMEOUT        => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                "Authorization: Bearer $token",
            ],
        ]);

        $response = curl_exec($curl);

        curl_close($curl);
        $response = json_decode($response);
        if ($response->status == 'success') {
            $paymentDetails = [
                'status'            => $response->status,
                'trx_id'            => $tnx_id,
                'amount'            => $response?->data?->amount,
                'amount_settled'    => $response?->data?->amount_settled,
                'currency'          => $response?->data?->currency,
                'charged_amount'    => $response?->data?->charged_amount,
                'app_fee'           => $response?->data?->app_fee,
                'merchant_fee'      => $response?->data?->merchant_fee,
                'card_last_4digits' => $response?->data?->card?->last_4digits,
            ];
            Session::put('payment_details', $paymentDetails);
            Session::put('after_success_transaction', $tnx_id);

            return response()->json(['message' => 'Payment Success.']);

        } else {
            $notification = __('Payment failed, please try again');
            return response()->json(['message' => $notification], 403);
        }

    }
    public function paystack_payment(Request $request) {
        $payment_setting = $this->get_basic_payment_info();

        $reference = $request->reference;
        $transaction = $request->tnx_id;
        $secret_key = $payment_setting?->paystack_secret_key;
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => "https://api.paystack.co/transaction/verify/$reference",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING       => '',
            CURLOPT_MAXREDIRS      => 10,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST  => 'GET',
            CURLOPT_HTTPHEADER     => [
                "Authorization: Bearer $secret_key",
                'Cache-Control: no-cache',
            ],
        ]);
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        $final_data = json_decode($response);
        if ($final_data->status == true) {
            $paymentDetails = [
                'status'             => $final_data?->data?->status,
                'transaction_id'     => $transaction,
                'requested_amount'   => $final_data?->data->requested_amount,
                'amount'             => $final_data?->data?->amount,
                'currency'           => $final_data?->data?->currency,
                'gateway_response'   => $final_data?->data?->gateway_response,
                'paid_at'            => $final_data?->data?->paid_at,
                'card_last_4_digits' => $final_data?->data->authorization?->last4,
            ];
            Session::put('payment_details', $paymentDetails);
            Session::put('after_success_transaction', $transaction);
            return response()->json(['message' => 'Payment Success.']);
        } else {
            $notification = __('Payment failed, please try again');
            return response()->json(['message' => $notification], 403);
        }
    }
    public function pay_via_mollie() {
        $after_success_url = route('payment-success');
        $after_failed_url = route('payment-failed');

        session()->put('after_success_url', $after_success_url);
        session()->put('after_failed_url', $after_failed_url);

        $payment_setting = $this->get_basic_payment_info();

        $mollie_credentials = (object) [
            'mollie_key' => $payment_setting->mollie_key,
        ];

        return $this->pay_with_mollie($mollie_credentials);
    }
    public function pay_with_mollie($mollie_credentials) {
        $payable_currency = session()->get('payable_currency');
        $paid_amount = session()->get('paid_amount');

        try {
            $mollie = new \Mollie\Api\MollieApiClient();
            $mollie->setApiKey($mollie_credentials->mollie_key);

            $payment = $mollie->payments->create([
                "amount"      => [
                    "currency" => "$payable_currency",
                    "value"    => "$paid_amount",
                ],
                "description" => userAuth()?->name,
                "redirectUrl" => route('mollie-payment-success'),
            ]);
            $payment = $mollie->payments->get($payment->id);

            session()->put('payment_id', $payment->id);
            session()->put('mollie_credentials', $mollie_credentials);

            return redirect($payment->getCheckoutUrl(), 303);

        } catch (Exception $ex) {
            info($ex->getMessage());
            return redirect()->route('payment-failed')->with(['message' => __('Payment failed, please try again'), 'alert-type' => 'error']);
        }

    }

    public function mollie_payment_success() {
        $mollie_credentials = Session::get('mollie_credentials');

        $mollie = new \Mollie\Api\MollieApiClient();
        $mollie->setApiKey($mollie_credentials->mollie_key);
        $payment = $mollie->payments->get(session()->get('payment_id'));

        if ($payment->isPaid()) {
            $paymentDetails = [
                'transaction_id' => $payment->id,
                'amount'         => $payment->amount->value,
                'currency'       => $payment->amount->currency,
                'fee'            => $payment->settlementAmount->value . ' ' . $payment->settlementAmount->currency,
                'description'    => $payment->description,
                'payment_method' => $payment->method,
                'status'         => $payment->status,
                'paid_at'        => $payment->paidAt,
            ];

            Session::put('payment_details', $paymentDetails);
            Session::put('after_success_transaction', session()->get('payment_id'));

            $after_success_url = Session::get('after_success_url');

            return redirect($after_success_url);

        } else {
            $after_failed_url = Session::get('after_failed_url');
            return redirect($after_failed_url);
        }
    }
    public function pay_via_instamojo() {
        $after_success_url = route('payment-success');
        $after_failed_url = route('payment-failed');

        session()->put('after_success_url', $after_success_url);
        session()->put('after_failed_url', $after_failed_url);

        $payment_setting = $this->get_basic_payment_info();

        $instamojo_credentials = (object) [
            'instamojo_api_key'    => $payment_setting->instamojo_api_key,
            'instamojo_auth_token' => $payment_setting->instamojo_auth_token,
            'account_mode'         => $payment_setting->instamojo_account_mode,
        ];

        return $this->pay_with_instamojo($instamojo_credentials);
    }
    public function pay_with_instamojo($instamojo_credentials) {
        $payable_currency = session()->get('payable_currency');
        $paid_amount = session()->get('paid_amount');

        $environment = $instamojo_credentials->account_mode;
        $api_key = $instamojo_credentials->instamojo_api_key;
        $auth_token = $instamojo_credentials->instamojo_auth_token;

        if ($environment == 'Sandbox') {
            $url = 'https://test.instamojo.com/api/1.1/';
        } else {
            $url = 'https://www.instamojo.com/api/1.1/';
        }

        try {
            $ch = curl_init();

            curl_setopt($ch, CURLOPT_URL, $url . 'payment-requests/');
            curl_setopt($ch, CURLOPT_HEADER, false);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER,
                ["X-Api-Key:$api_key",
                    "X-Auth-Token:$auth_token"]);
            $payload = [
                'purpose'                 => env('APP_NAME'),
                'amount'                  => $paid_amount,
                'phone'                   => '918160651749',
                'buyer_name'              => userAuth()?->name,
                'redirect_url'            => route('instamojo-success'),
                'send_email'              => true,
                'webhook'                 => 'http://www.example.com/webhook/',
                'send_sms'                => true,
                'email'                   => userAuth()?->email,
                'allow_repeated_payments' => false,
            ];
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
            $response = curl_exec($ch);
            curl_close($ch);
            $response = json_decode($response);
            session()->put('instamojo_credentials', $instamojo_credentials);

            if (!empty($response?->payment_request?->longurl)) {
                return redirect($response?->payment_request?->longurl);
            } else {
                return redirect()->route('payment-failed')->with(['message' => __('Payment failed, please try again'), 'alert-type' => 'error']);
            }

        } catch (Exception $ex) {
            info($ex->getMessage());
            return redirect()->route('payment-failed')->with(['message' => __('Payment failed, please try again'), 'alert-type' => 'error']);
        }

    }
    public function instamojo_success(Request $request) {

        $instamojo_credentials = Session::get('instamojo_credentials');

        $input = $request->all();
        $environment = $instamojo_credentials->account_mode;
        $api_key = $instamojo_credentials->instamojo_api_key;
        $auth_token = $instamojo_credentials->instamojo_auth_token;

        if ($environment == 'Sandbox') {
            $url = 'https://test.instamojo.com/api/1.1/';
        } else {
            $url = 'https://www.instamojo.com/api/1.1/';
        }

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url . 'payments/' . $request->get('payment_id'));
        curl_setopt($ch, CURLOPT_HEADER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER,
            ["X-Api-Key:$api_key",
                "X-Auth-Token:$auth_token"]);
        $response = curl_exec($ch);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            $after_failed_url = Session::get('after_failed_url');

            return redirect($after_failed_url);
        } else {
            $data = json_decode($response);
        }

        if ($data->success == true) {
            if ($data->payment->status == 'Credit') {
                Session::put('after_success_transaction', $request->get('payment_id'));
                Session::put('paid_amount', $data->payment->amount);
                $after_success_url = Session::get('after_success_url');

                return redirect($after_success_url);
            }
        } else {
            $after_failed_url = Session::get('after_failed_url');

            return redirect($after_failed_url);
        }
    }
}
