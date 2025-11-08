<?php

use App\Exceptions\AccessPermissionDeniedException;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\BasicPayment\app\Enums\BasicPaymentSupportedCurrencyListEnum;
use Modules\BasicPayment\app\Models\BasicPayment;
use Modules\BasicPayment\app\Services\PaymentMethodService;
use Modules\Brand\app\Models\Brand;
use Modules\Currency\app\Models\MultiCurrency;
use Modules\GlobalSetting\app\Models\Setting;
use Modules\Language\app\Models\Language;
use Modules\OurTeam\app\Models\OurTeam;
use Modules\PageBuilder\app\Models\CustomizeablePage;
use Modules\Product\app\Models\ProductCategory;
use Modules\SiteAppearance\app\Models\SectionSetting;
use Modules\SocialLink\app\Models\SocialLink;
use Modules\Testimonial\app\Models\Testimonial;
use Nwidart\Modules\Facades\Module;
use Spatie\LaravelImageOptimizer\Facades\ImageOptimizer;

/**
 * @param  string|null $oldFile
 * @return mixed
 */
function file_upload(UploadedFile $file, string $path = 'uploads/custom-images/', string $oldFile = '', bool $optimize = false) {
    $extention = $file->getClientOriginalExtension();
    $file_name = 'wsus-img' . date('-Y-m-d-h-i-s-') . rand(999, 9999) . '.' . $extention;
    $file_name = $path . $file_name;
    $file->move(public_path($path), $file_name);

    try {
        if ($oldFile && !str($oldFile)->contains('uploads/website-images') && File::exists(public_path($oldFile))) {
            unlink(public_path($oldFile));
        }

        if ($optimize) {
            ImageOptimizer::optimize(public_path($file_name));
        }
    } catch (Exception $e) {
        Log::info($e->getMessage());
    }

    return $file_name;
}
/**
 * Uploads a file to the specified storage folder and optionally optimizes it.
 *
 * @param  UploadedFile  $file
 * @param  string  $path
 * @param  string|null  $oldFile
 * @return string
 */
function file_upload_storage_folder(UploadedFile $file, string $path = 'uploads/', string $oldFile = ''): string {
    try {
        $path = rtrim($path, '/') . '/';

        $extension = $file->getClientOriginalExtension();
        $fileName = 'wsus-img-' . now()->format('Y-m-d-H-i-s') . '-' . rand(1000, 9999) . '.' . $extension;

        Storage::putFileAs("public/$path", $file, $fileName);

        if (!empty($oldFile) && Storage::exists($oldFile)) {
            Storage::delete($oldFile);
        }
        return $fileName;
    } catch (\Exception $e) {
        Log::error('File upload error: ' . $e->getMessage());
        return '';
    }
}
// file upload method
if (!function_exists('allLanguages')) {
    /**
     * @return mixed
     */
    function allLanguages() {
        $allLanguages = Cache::rememberForever('allLanguages', function () {
            return Language::select('code', 'is_default', 'name', 'direction', 'status')->get();
        });
        return $allLanguages;
    }
}

if (!function_exists('getSessionLanguage')) {
    /**
     * @return mixed
     */
    function getSessionLanguage(): string {
        if (!session()->has('lang')) {
            session()->put('lang', config('app.locale'));
            session()->forget('text_direction');
            session()->put('text_direction', 'ltr');
        }

        $lang = Session::get('lang');

        return $lang;
    }
}
if (!function_exists('setLanguage')) {
    /**
     * @param $code
     */
    function setLanguage($code) {
        $lang = Language::whereCode($code)->first();

        if (session()->has('lang')) {
            sessionForgetLangChang();
        }
        if ($lang) {
            session()->put('lang', $lang->code);
            session()->put('text_direction', $lang->direction);

            return true;
        }
        session()->put('lang', config('app.locale'));

        return false;
    }
}
if (!function_exists('sessionForgetLangChang')) {
    function sessionForgetLangChang() {
        session()->forget('lang');
        session()->forget('text_direction');
    }
}

if (!function_exists('allCurrencies')) {
    /**
     * @return mixed
     */
    function allCurrencies() {
        $allCurrencies = Cache::rememberForever('allCurrencies', function () {
            return MultiCurrency::all();
        });
        return $allCurrencies;
    }
}

if (!function_exists('getSessionCurrency')) {
    function getSessionCurrency(): string {
        if (!session()->has('currency_code') || !session()->has('currency_rate') || !session()->has('currency_position')) {
            $currency = allCurrencies()->where('is_default', 'yes')->first();
            session()->put('currency_code', $currency->currency_code);
            session()->forget('currency_position');
            session()->put('currency_position', $currency->currency_position);
            session()->forget('currency_icon');
            session()->put('currency_icon', $currency->currency_icon);
            session()->forget('currency_rate');
            session()->put('currency_rate', $currency->currency_rate);
        }

        return Session::get('currency_code');
    }
}

function admin_lang() {
    return Session::get('admin_lang');
}

// calculate currency
/**
 * @return mixed
 */
if (!function_exists('currency')) {
    function currency($price, $currency_symbol = true, $decimal = true) {
        getSessionCurrency();
        $currency_icon = Session::get('currency_icon');
        $currency_rate = Session::has('currency_rate') ? Session::get('currency_rate') : 1;
        $currency_position = Session::get('currency_position');

        $price = $price * $currency_rate;

        if ($decimal) {
            $price = number_format($price, 2, '.', ',');
        }

        if ($currency_symbol) {
            switch ($currency_position) {
            case 'before_price':
                $price = $currency_icon . $price;
                break;
            case 'before_price_with_space':
                $price = $currency_icon . ' ' . $price;
                break;
            case 'after_price':
                $price = $price . $currency_icon;
                break;
            case 'after_price_with_space':
                $price = $price . ' ' . $currency_icon;
                break;
            default:
                $price = $currency_icon . $price;
                break;
            }
        }
        return $price;
    }
}
// calculate currency
if (!function_exists('specific_currency_with_icon')) {
    function specific_currency_with_icon($currency_code, $price) {
        return "{$price} ({$currency_code})";
    }
}

// custom decode and encode input value
/**
 * @return mixed
 */
function html_decode($text) {
    $after_decode = htmlspecialchars_decode($text, ENT_QUOTES);

    return $after_decode;
}
if (!function_exists('currectUrlWithQuery')) {
    /**
     * @return mixed
     */
    function currectUrlWithQuery($code) {
        $currentUrlWithQuery = request()->fullUrl();

        // Parse the query string
        $parsedQuery = parse_url($currentUrlWithQuery, PHP_URL_QUERY);

        // Check if the 'code' parameter already exists
        $codeExists = false;
        if ($parsedQuery) {
            parse_str($parsedQuery, $queryArray);
            $codeExists = isset($queryArray['code']);
        }

        if ($codeExists) {
            $updatedUrlWithQuery = preg_replace('/(\?|&)code=[^&]*/', '$1code=' . $code, $currentUrlWithQuery);
        } else {
            $updatedUrlWithQuery = $currentUrlWithQuery . ($parsedQuery ? '&' : '?') . http_build_query(['code' => $code]);
        }

        return $updatedUrlWithQuery;
    }
}

if (!function_exists('checkAdminHasPermission')) {
    /**
     * @param $permission
     */
    function checkAdminHasPermission($permission): bool {
        return Auth::guard('admin')->user()->can($permission) ? true : false;
    }
}

if (!function_exists('checkAdminHasPermissionAndThrowException')) {
    /**
     * @param $permission
     */
    function checkAdminHasPermissionAndThrowException($permission) {
        if (!checkAdminHasPermission($permission)) {
            throw new AccessPermissionDeniedException();
        }
    }
}
if (!function_exists('checkAdminHasPermissionsAndThrowException')) {
    /**
     * Check if the admin has all specified permissions; throw an exception if not.
     *
     * @param array $permissions
     * @throws AccessPermissionDeniedException
     */
    function checkAdminHasPermissionsAndThrowException(array $permissions): void {
        foreach ($permissions as $permission) {
            checkAdminHasPermissionAndThrowException($permission);
        }
    }
}

if (!function_exists('getSettingStatus')) {
    /**
     * @return mixed
     */
    function getSettingStatus($key) {
        if (Cache::has('setting')) {
            $setting = Cache::get('setting');
            if (!is_null($key)) {
                return $setting->$key == 'active' ? true : false;
            }
        } else {
            try {
                return Setting::where('key', $key)->first()?->value == 'active' ? true : false;
            } catch (Exception $e) {
                Log::info($e->getMessage());

                return false;
            }
        }

        return false;
    }
}
if (!function_exists('checkCredentials')) {
    function checkCredentials() {
        $checkCredentials = [];

        if (Cache::has('setting') && $settings = Cache::get('setting')) {

            if ($settings->mail_host == 'mail_host' || $settings->mail_username == 'mail_username' || $settings->mail_password == 'mail_password' || $settings->mail_host == '' || $settings->mail_port == '' || $settings->mail_username == '' || $settings->mail_password == '') {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Mail credentials not found'),
                    'description' => __('This may create a problem while sending email. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.email-configuration',
                ];
            }

            if ($settings->recaptcha_status !== 'inactive' && ($settings->recaptcha_site_key == 'recaptcha_site_key' || $settings->recaptcha_secret_key == 'recaptcha_secret_key' || $settings->recaptcha_site_key == '' || $settings->recaptcha_secret_key == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Google Recaptcha credentials not found'),
                    'description' => __('This may create a problem while submitting any form submission from website. Please fill up the credential from google account.'),
                    'route'       => 'admin.credential-setting',
                ];
            }
            if ($settings->googel_tag_status !== 'inactive' && ($settings->googel_tag_id == 'googel_tag_id' || $settings->googel_tag_id == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Google Tag credentials not found'),
                    'description' => __('This may create a problem with analyzing your website through Google Tag Manager. Please fill in the credentials to avoid any issues.'),
                    'route'       => 'admin.credential-setting',
                ];
            }

            if ($settings->pixel_status !== 'inactive' && ($settings->pixel_app_id == 'pixel_app_id' || $settings->pixel_app_id == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Facebook Pixel credentials not found'),
                    'description' => __('This may create a problem to analyze your website. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.credential-setting',
                ];
            }

            if ($settings->google_login_status !== 'inactive' && ($settings->gmail_client_id == 'google_client_id' || $settings->gmail_secret_id == 'google_secret_id' || $settings->gmail_client_id == '' || $settings->gmail_secret_id == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Google login credentials not found'),
                    'description' => __('This may create a problem while logging in using google. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.credential-setting',
                ];
            }

            if ($settings->google_analytic_status !== 'inactive' && ($settings->google_analytic_id == 'google_analytic_id' || $settings->google_analytic_id == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Google Analytic credentials not found'),
                    'description' => __('This may create a problem to analyze your website. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.credential-setting',
                ];
            }

            if ($settings->tawk_status !== 'inactive' && ($settings->tawk_chat_link == 'tawk_chat_link' || $settings->tawk_chat_link == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Tawk Chat Link credentials not found'),
                    'description' => __('This may create a problem to analyze your website. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.credential-setting',
                ];
            }
        }

        if (!Cache::has('basic_payment') && Module::isEnabled('BasicPayment')) {
            Cache::rememberForever('basic_payment', function () {
                $payment_info = BasicPayment::get();
                $basic_payment = [];
                foreach ($payment_info as $payment_item) {
                    $basic_payment[$payment_item->key] = $payment_item->value;
                }

                return (object) $basic_payment;
            });
        }

        if (Cache::has('basic_payment') && $basicPayment = Cache::get('basic_payment')) {
            if ($basicPayment->stripe_status !== 'inactive' && ($basicPayment->stripe_secret == 'stripe_secret' || $basicPayment->stripe_secret == '')) {

                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Stripe credentials not found'),
                    'description' => __('This may create a problem while making payment. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.basicpayment',
                ];
            }

            if ($basicPayment->paypal_status !== 'inactive' && ($basicPayment->paypal_client_id == 'paypal_client_id' || $basicPayment->paypal_secret_key == 'paypal_secret_key' || $basicPayment->paypal_client_id == '' || $basicPayment->paypal_secret_key == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Paypal credentials not found'),
                    'description' => __('This may create a problem while making payment. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.basicpayment',
                ];
            }

            if ($basicPayment->razorpay_status !== 'inactive' && ($basicPayment->razorpay_key == 'razorpay_key' || $basicPayment->razorpay_secret == 'razorpay_secret' || $basicPayment->razorpay_key == '' || $basicPayment->razorpay_secret == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Razorpay credentials not found'),
                    'description' => __('This may create a problem while making payment. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.basicpayment',
                ];
            }

            if ($basicPayment->flutterwave_status !== 'inactive' && ($basicPayment->flutterwave_public_key == 'flutterwave_public_key' || $basicPayment->flutterwave_secret_key == 'flutterwave_secret_key' || $basicPayment->flutterwave_public_key == '' || $basicPayment->flutterwave_secret_key == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Flutterwave credentials not found'),
                    'description' => __('This may create a problem while making payment. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.basicpayment',
                ];
            }

            if ($basicPayment->paystack_status !== 'inactive' && ($basicPayment->paystack_public_key == 'paystack_public_key' || $basicPayment->paystack_secret_key == 'paystack_secret_key' || $basicPayment->paystack_public_key == '' || $basicPayment->paystack_secret_key == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Paystack credentials not found'),
                    'description' => __('This may create a problem while making payment. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.basicpayment',
                ];
            }

            if ($basicPayment->mollie_status !== 'inactive' && ($basicPayment->mollie_key == 'mollie_key' || $basicPayment->mollie_key == '')) {
                $checkCredentials[] = (object) [
                    'status'      => true,
                    'message'     => __('Mollie credentials not found'),
                    'description' => __('This may create a problem while making payment. Please fill up the credential to avoid any problem.'),
                    'route'       => 'admin.basicpayment',
                ];
            }
        }

        return (object) $checkCredentials;
    }
}

if (!function_exists('isRoute')) {
    /**
     * @param array $route
     */
    function isRoute(string | array $route, ?string $returnValue = null) {
        if (is_array($route)) {
            foreach ($route as $value) {
                if (Route::is($value)) {
                    return is_null($returnValue) ? true : $returnValue;
                }
            }

            return false;
        }

        if (Route::is($route)) {
            return is_null($returnValue) ? true : $returnValue;
        }

        return false;
    }
}
if (!function_exists('customPages')) {
    function customPages() {
        return CustomizeablePage::select('id', 'slug')->with('translation:customizeable_page_id,title,description')->where('status', 1)->get();
    }
}
if (!function_exists('socialLinks')) {
    function socialLinks() {
        return Cache::rememberForever('socialLinks', function () {
            return SocialLink::select('title', 'icon', 'link')->latest()->get();
        });
    }
}
if (!function_exists('mainCategories')) {
    function mainCategories() {
        return Cache::rememberForever('mainCategories', function () {
            return ProductCategory::select('slug', 'image', 'name')->active()->withCount('products')->orderBy('products_count', 'desc')->orderBy('name', 'asc')->get();
        });
    }
}
if (!function_exists('sectionSettings')) {
    function sectionSettings() {
        return Cache::rememberForever('sectionSettings', function () {
            return SectionSetting::first();
        });
    }
}
if (!function_exists('ourTeam')) {
    function ourTeam() {
        return Cache::rememberForever('ourTeam', function () {
            return OurTeam::select('name', 'designation', 'image', 'facebook', 'twitter', 'linkedin', 'instagram')->active()->latest()->get();
        });
    }
}
if (!function_exists('testimonials')) {
    function testimonials() {
        return Cache::rememberForever('testimonials', function () {
            return Testimonial::select('image', 'name', 'designation', 'comment', 'rating')->active()->latest()->get();
        });
    }
}
if (!function_exists('partners')) {
    function partners() {
        return Cache::rememberForever('partners', function () {
            return Brand::select('image', 'name', 'url')->active()->latest()->get();
        });
    }
}

if (!function_exists('paidCurrencyReformat')) {
    /**
     * @return mixed
     */
    function paidCurrencyReformat($paid_amount, $payable_currency, $gateway_name) {
        $paymentService = app(PaymentMethodService::class);
        if ($paymentService->getValue($gateway_name) == str('Razorpay')->lower() || $paymentService->getValue($gateway_name) == str('Stripe')->lower()) {
            if ($paymentService->getValue($gateway_name) == str('Stripe')->lower()) {
                $allCurrencyCodes = BasicPaymentSupportedCurrencyListEnum::getStripeSupportedCurrencies();

                if (in_array(Str::upper($payable_currency), $allCurrencyCodes['non_zero_currency_codes'])) {
                    $paid_amount = $paid_amount;
                } elseif (in_array(Str::upper($payable_currency), $allCurrencyCodes['three_digit_currency_codes'])) {
                    $paid_amount = (int) rtrim(strval($paid_amount), '0');
                } else {
                    $paid_amount = floatval($paid_amount / 100);
                }
            } else {
                $paid_amount = floatval($paid_amount / 100);
            }
        }

        return $paid_amount;
    }
}

if (!function_exists('convertWithCurrencyRate')) {
    /**
     * @return mixed
     */
    function convertWithCurrencyRate($amount, $currency = 'usd') {
        $currency = str($currency)->upper();

        $targetCurrency = MultiCurrency::where('currency_code', $currency)->first();

        return $targetCurrency ? round(floatval($amount) * floatval($targetCurrency->currency_rate), 2) : round($amount, 2);
    }
}
if (!function_exists('generateUniqueSlug')) {
    /**
     * Generate a unique slug for a model based on an initial base slug.
     *
     * @param string $model The model class to check for existing slugs (e.g., Course::class).
     * @param string $title The title to convert to a base slug.
     * @return string A unique slug string that can be safely used in the model.
     */
    function generateUniqueSlug($model, $title): string {
        $baseSlug = Str::slug($title, '-');

        $slug = $baseSlug;
        $counter = 1;

        while ($model::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }
        return $slug;
    }
}
if (!function_exists('userAuth')) {
    function userAuth() {
        return Auth::guard('web')->user();
    }
}
if (!function_exists('adminAuth')) {
    function adminAuth() {
        return Auth::guard('admin')->user();
    }
}
if (!function_exists('convertPHPSizeToBytes')) {
    function convertPHPSizeToBytes($size) {
        $suffix = strtoupper(substr($size, -1));
        $value = (int) substr($size, 0, -1);
        switch ($suffix) {
        case 'G':
            $value *= 1024 * 1024 * 1024;
            break;
        case 'M':
            $value *= 1024 * 1024;
            break;
        case 'K':
            $value *= 1024;
            break;
        }
        return $value;
    }
}
if (!function_exists('bytesToMegabytes')) {
    function bytesToMegabytes(float $bytes): float {
        $result = $bytes / 1048576;
        return (float) number_format($result, 2);
    }
}
if (!function_exists('megabytesToBytes')) {
    function megabytesToBytes(float $megabytes): float {
        return $megabytes * 1048576;
    }
}
if (!function_exists('serverMaxUploadSize')) {
    function serverMaxUploadSize() {
        $upload_max_filesize = convertPHPSizeToBytes(ini_get('upload_max_filesize'));
        $post_max_size = convertPHPSizeToBytes(ini_get('post_max_size'));
        $max_upload_size = min($upload_max_filesize, $post_max_size);
        return $max_upload_size;
    }
}
if (!function_exists('processText')) {
    function processText($text) {
        $patternSquareBrackets = '/\[(.*?)\]/';
        $replacementSquareBrackets = '<span>$1</span>';
        $text = preg_replace($patternSquareBrackets, $replacementSquareBrackets, $text);

        return $text;
    }
}

if (!function_exists('isMultiVendor')) {
    function isMultiVendor() {
        $setting = Cache::get('setting');
        return $setting?->vendor_type == Setting::MULTI_VENDOR;
    }
}
// Calculate total with discount
if (!function_exists('totalAmount')) {
    function totalAmount($totalAmount = null): object {
        if (is_null($totalAmount)) {
            $totalAmount = userAuth()?->cart_total;
        }
        $discount = 0.00;
        $total = $totalAmount;

        if (session()->has('discount') && session()->has('discount_type')) {
            $discount = session()->get('discount');
            $discount_type = session()->get('discount_type');

            if ($discount_type === 'percentage') {
                $discount = $totalAmount * ($discount / 100);
            }

            $total = $totalAmount - $discount;
        }

        return (object) ['subtotal' => $totalAmount, 'discount' => $discount, 'total' => $total];
    }
}
if (!function_exists('update_plan_usage_tracker')) {
    function update_plan_usage_tracker($user, int $uploadProducts, int $featureDuration, int $featuredLimit): void {
        $tracker = $user->plan_usage_tracker()->firstOrCreate(
            [],
            [
                'upload_product_limit'   => 0,
                'used_upload_count'      => 0,
                'used_coupon_count'      => 0,
                'featured_product_limit' => [7 => 0],
                'used_featured_count'    => [7 => 0],
            ]
        );
        $tracker->increment('upload_product_limit', $uploadProducts);

        // 2. Update featured product limit for the given duration
        $limits = $tracker->featured_product_limit ?? [];
        if (!is_array($limits)) {
            $limits = json_decode($limits, true);
        }

        $durationKey = (string) $featureDuration;
        $limits[$durationKey] = ($limits[$durationKey] ?? 0) + $featuredLimit;

        $tracker->featured_product_limit = $limits;
        $tracker->save();
    }
}
if (!function_exists('is_not_upload_product')) {
    /**
     * Check if the user is restricted from uploading products based on their subscription plan.
     *
     * @return bool | RedirectResponse
     */
    function is_not_upload_product($user): bool | RedirectResponse {
        if (is_subscription()) {
            $tracker = $user->plan_usage_tracker;

            if (!$tracker || $tracker->upload_product_limit === 0 || ($tracker->upload_product_limit - $tracker->used_upload_count) <= 0) {
                return redirect()->route('pricing-plan')->with([
                    'alert-type' => 'error',
                    'message'    => __('Upload limit reached. Please upgrade your plan to add more products.'),
                ]);
            }
        }

        return false;
    }
}
if (!function_exists('is_subscription')) {
    function is_subscription(): bool {
        return cache()->get('setting')?->commission_type === 'subscription';
    }
}
