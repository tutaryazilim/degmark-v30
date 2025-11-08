<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\Blog\app\Models\Blog;
use Modules\Order\app\Models\Order;
use App\Http\Controllers\Controller;
use Modules\Product\app\Models\Product;
use Modules\NewsLetter\app\Models\NewsLetter;
use Modules\Order\app\Models\OrderItem;
use Modules\PaymentWithdraw\app\Models\WithdrawRequest;
use Modules\Subscription\app\Models\SubscriptionHistory;

class DashboardController extends Controller
{
    /**
     * @param Request $request
     */
    public function dashboard(Request $request) {
        $dataCal = [];
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();
        $first_date = $start->toDateString();
        $lastDayofMonth = $end->toDateString();

        if ($request->filled('year') && $request->filled('month')) {
            $year = $request->input('year');
            $month = $request->input('month');

            $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();
        } elseif ($request->filled('year')) {
            $year = $request->input('year');

            $start = Carbon::createFromDate($year, 1, 1)->startOfYear();
            $end = $start->copy()->endOfYear();
        }

        $data = Order::selectRaw('DATE(created_at) as date, SUM(amount_usd) as total_price')
            ->where('payment_status', 'success')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('date')
            ->get();

        $dates = [];

        while ($start <= $end) {
            $dates[] = $start->toDateString();
            $start->addDay();
        }

        $dataCal = array_fill_keys($dates, 0);

        foreach ($data as $item) {
            $dataCal[$item->date] = $item->total_price;
        }

        $data = [];
        $data['monthly_data'] = json_encode(array_values($dataCal));
        $data['total_product'] = Product::select('id')->get();
        $data['total_approved_product'] = Product::select('id')->approved()->get();
        $data['total_pending_product'] = Product::select('id')->pending()->get();
        $data['total_resubmitted_product'] = Product::select('id')->resubmitted()->get();


        $data['total_order'] = Order::select('id')->get();
        $data['payment_pending'] = Order::select('id')->paymentPending()->get();

        $data['monthly_sales'] = Order::whereBetween('created_at', [$first_date, $lastDayofMonth])->paymentSuccess()->sum('amount_usd');
        $data['sales_lifetime'] = Order::paymentSuccess()->sum('amount_usd');


        if (cache()->get('setting')?->commission_type != 'subscription') {
            $data['monthly_profit'] = OrderItem::whereBetween('created_at', [$first_date, $lastDayofMonth])->whereRelation('order','payment_status','success')->sum('buyer_fee');;
            $data['lifetime_profit'] = OrderItem::whereRelation('order','payment_status','success')->sum('buyer_fee');
        }else{
            $data['total_soft_rejected_product'] = Product::select('id')->softRejected()->get();
            $data['total_hard_rejected_product'] = Product::select('id')->hardRejected()->get();
        }
        $data['total_user'] = User::select('id')->notAdminUser()->get();
        $data['total_author'] = User::select('id')->onlyAuthor()->get();
        $data['total_newsletter'] = NewsLetter::select('id')->get();

        $data['total_withdraw'] = WithdrawRequest::sum('total_amount');
        $data['active_withdraw'] = WithdrawRequest::active()->sum('total_amount');
        $data['pending_withdraw'] = WithdrawRequest::pending()->sum('total_amount');



        $data['oldestYear'] = Carbon::parse(Order::select('created_at')->orderBy('created_at', 'asc')->first()?->created_at)->year ?? Carbon::now()->year;
        $data['latestYear'] = Carbon::parse(Order::select('created_at')->orderBy('created_at', 'desc')->first()?->created_at)->year ?? Carbon::now()->year;

        
        

        if (checkAdminHasPermission('blog.view')) {
            $data['latestBlogPosts'] = Blog::with([
                'translation'          => function ($query) {
                    $query->select('blog_id', 'title');
                },
                'category'             => function ($query) {
                    $query->select('id', 'slug');
                },
                'category.translation' => function ($query) {
                    $query->select('blog_category_id', 'title');
                }])->withCount(['comments' => function ($query) {$query->active();}])->active()->latest()->take(5)->get();
        }

        if (checkAdminHasPermission('product.view')) {
            $data['latestProducts'] = Product::with([
                'category' => function ($query) {
                    $query->select('id', 'slug', 'name');
                },
                'subCategory' => function ($query) {
                    $query->select('id', 'slug', 'name');
                }
                ])->latest()->take(5)->get();
        }
        if (checkAdminHasPermission('order.management')) {
            $data['latestOrders'] = Order::with('user')->latest()->take(5)->get();
        }

        if (checkAdminHasPermission('customer.view')) {
            $data['latestCustomers'] = User::select('id', 'name', 'is_banned', 'created_at', 'email_verified_at')->latest()->take(5)->get();
        }
        return view('admin.dashboard', $data);
    }

    public function setLanguage()
    {
        $action = setLanguage(request('code'));

        if ($action) {
            $notification = __('Language Changed Successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->back()->with($notification);
        }

        $notification = __('Language Changed Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }

    public function setCurrency()
    {
        $currency = allCurrencies()->where('currency_code', request('currency'))->first();

        if (session()->has('currency_code')) {
            session()->forget('currency_code');
            session()->forget('currency_position');
            session()->forget('currency_icon');
            session()->forget('currency_rate');
        }
        if ($currency) {
            session()->put('currency_code', $currency->currency_code);
            session()->put('currency_position', $currency->currency_position);
            session()->put('currency_icon', $currency->currency_icon);
            session()->put('currency_rate', $currency->currency_rate);

            $notification = __('Currency Changed Successfully');
            $notification = ['message' => $notification, 'alert-type' => 'success'];

            return redirect()->back()->with($notification);
        }
        getSessionCurrency();
        $notification = __('Currency Changed Successfully');
        $notification = ['message' => $notification, 'alert-type' => 'success'];

        return redirect()->back()->with($notification);
    }
    public function storage_image_view($filename) {
        $path = storage_path("app/public/uploads/{$filename}");
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->file($path);
    }
    public function storage_image_download($filename) {
        $path = storage_path("app/public/uploads/{$filename}");
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path);
    }

    /**
     * @param $uuid
     * @param $type
     */
    public function invoice(Request $request, $uuid, $type = 'order')
    {
        if ($type == 'order') {
            $order = Order::whereUuid($uuid)->firstOrFail();
        } else {
            $order = SubscriptionHistory::whereUuid($uuid)->firstOrFail();
        }

        dd($order, $request->all());
    }
}
