<?php

namespace App\Http\Controllers\Frontend;

use Exception;
use App\Models\User;
use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use App\Rules\CustomRecaptcha;
use App\Traits\GlobalMailTrait;
use Modules\Order\app\Models\Order;
use App\Http\Controllers\Controller;
use Modules\Product\app\Models\Product;
use Modules\GlobalSetting\app\Models\Setting;
use Modules\Product\app\Models\ProductReview;
use Modules\Product\app\Models\ProductComment;
use Modules\PageBuilder\app\Models\ProductTypePage;
use Modules\PageBuilder\app\Models\BecomeAuthorPage;

class UserDashboardController extends Controller {
    use GlobalMailTrait;
    public function dashboard() {
        $user = User::withCount([
            'product_reviews' => function ($q) {
                $q->active();
            },
            'order_items as order_items_count' => function ($query) {
                $query->whereHas('order', function ($q) {
                    $q->where('payment_status', OrderStatus::COMPLETED);
                });
            },
        ])
        ->withSum([
            'orders as completed_orders_amount_sum' => function ($query) {
                $query->where('payment_status', OrderStatus::COMPLETED);
            }
        ], 'amount_usd')
        ->find(userAuth()->id);

        return view('frontend.profile.dashboard', compact('user'));
    }
    public function become_an_author_page() {
        if (userAuth()->is_author == true) {
            abort(404);
        }
        $become_author = BecomeAuthorPage::select('id', 'image', 'item_one_image', 'item_two_image', 'item_three_image', 'item_four_image')->with('translation:become_author_page_id,top_title,title,description,item_one_title,item_two_title,item_three_title,item_four_title')->first();
        return view('frontend.profile.become-author', compact('become_author'));
    }
    public function become_an_author() {
        $user = userAuth();
        if ($user->is_author == true) {
            abort(404);
        }
        $user->is_author = true;
        $user->save();
        return redirect()->route('home')->with(['alert-type' => 'success', 'message' => __('Congratulations! You are now an author.')]);
    }
    public function select_product_category() {
        $product_category_page = ProductTypePage::select('id', 'image')->with('translation:product_type_page_id,title,description')->first();
        return view('frontend.profile.select-category', compact('product_category_page'));
    }
    public function reviews(Request $request) {
        $query = ProductReview::query()->where('user_id',userAuth()->id)->active();

        $query->when($request->filled('rating'), function ($qa) use ($request) {
            $rating = $request->rating;
            if ($rating == 5) {
                $qa->where('rating', '=', $rating);
            } else {
                $qa->where('rating', '>', $rating)->where('rating', '<', $rating + 1);
            }
        });

        switch ($request?->orderby) {
        case 'oldest':
            $query->orderBy('id');
            break;
        default:
            $query->orderByDesc('id');
            break;
        }

        $reviews = $query->paginate(6)->withQueryString();

        return view('frontend.profile.reviews', compact('reviews'));
    }

    public function product_comment(Request $request) {
        $setting = cache()->get('setting');
        $request->validate([
            'comment'              => 'required',
            'g-recaptcha-response' => $setting->recaptcha_status == 'active' ? ['required', new CustomRecaptcha()] : '',
        ], [
            'comment.required' => trans('Comment is required'),
        ]);

        $user = userAuth();
        $comment = new ProductComment();
        $comment->product_id = $request->product_id;
        $comment->user_id = $user->id;
        $comment->comment = $request->comment;
        $comment->status = true;
        $comment->save();

        return redirect()->back()->with(['alert-type' => 'success', 'message' => __('Comment submitted successfully')]);
    }
    public function contact_with_author(Request $request) {
        $setting = cache()->get('setting');

        $user = userAuth();
        if ($user->email == $request->email) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('You cannot contact yourself.')]);
        }

        $request->validate([
            'subject'              => 'required',
            'message'              => 'required',
            'g-recaptcha-response' => $setting->recaptcha_status == 'active' ? ['required', new CustomRecaptcha()] : '',
        ], [
            'subject.required' => __('Subject is required'),
            'message.required' => __('Message is required'),
        ]);

        try {
            $str_replace = [
                'name'    => $user->name,
                'phone'   => $user->phone,
                'email'   => $user->email,
                'subject' => $request->subject,
                'message' => $request->message,
            ];
            [$subject, $message] = $this->fetchEmailTemplate('contact_mail', $str_replace);
            $this->sendMail($request->email, $subject, $message);
        } catch (\Exception $e) {
            info($e->getMessage());
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('Something went wrong')]);
        }
        return redirect()->back()->with(['alert-type' => 'success', 'message' => __('Message submit successfully')]);
    }

    public function orders() {
        $orders = Order::where('user_id', userAuth()->id)->latest()->paginate(6);
        return view('frontend.profile.order', compact('orders'));
    }
    public function order_show($order_id) {
        $order = Order::with(['user', 'order_items.product'])->where('order_id', $order_id)->where('user_id', userAuth()->id)->firstOrFail();
        return view('frontend.profile.invoice', compact('order'));
    }
    public function download(Request $request) {
        $user = userAuth();
        $order_items = $user?->order_items()->with(['product' => function ($query) {
            $query->select('id', 'user_id', 'product_category_id', 'title', 'slug', 'thumbnail', 'regular_price', 'extended_price')->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'author:id,name']);
        }, 'product.reviews' => function ($q) use ($user) {
            $q->where('user_id', $user->id)->first();
        }])->whereRelation('order','payment_status',OrderStatus::COMPLETED)->paginate(6);

        return view('frontend.profile.download', compact('order_items'));
    }
    public function downloadProduct($slug) {
        try {
            $product = Product::select('title', 'main_file')->whereSlug($slug)->whereHas('order_items', function ($q) {
                $q->whereHas('order', function ($query) {
                    $query->where('user_id', userAuth()->id)->where('payment_status', OrderStatus::COMPLETED);
                });
            })->firstOrFail();

            $response = $product->download();

            if (isset($response->type) && $response->type == "error") {
                throw new Exception($response->message);
            }
            return $response;
        } catch (Exception $e) {
            info($e->getMessage());
            return back();
        }
    }

    public function productReview(Request $request, $slug) {
        $setting = cache()->get('setting');
    
        $request->validate([
            'review'               => 'required',
            'rating'               => 'required|numeric|between:1,5',
            'g-recaptcha-response' => $setting?->recaptcha_status == 'active' ? ['required', new CustomRecaptcha()] : '',
        ], [
            'review.required'               => __('Review is required'),
            'rating.required'               => __('Rating is required'),
            'g-recaptcha-response.required' => __('Please complete the recaptcha to submit the form'),
        ]);

        $existingReview = ProductReview::where('user_id', userAuth()->id)
            ->whereHas('product', fn($q) => $q->where('slug', $slug))
            ->exists();
    
        if ($existingReview) {
            return redirect()->back()->with([
                'message' => __('You have already reviewed this product.'),
                'alert-type' => 'warning'
            ]);
        }
    
        $product = Product::select('id')->whereSlug($slug)
            ->whereHas('order_items.order', fn($q) => $q->where('user_id', userAuth()->id)->where('payment_status', OrderStatus::COMPLETED))
            ->firstOrFail();
    
        $approved_status = cache('setting')?->review_auto_approved ?? Setting::where('key', 'review_auto_approved')->value('value');
    
        $review = new ProductReview();
        $review->user_id = userAuth()->id;
        $review->product_id = $product->id;
        $review->review = $request->review;
        $review->rating = $request->rating;
        $review->status = $approved_status == 'active';
    
        $review->save();
    
        $notification = $review->status 
            ? ['message' => __('Review Added Successfully'), 'alert-type' => 'success']
            : ['message' => __('Review Added, wait for admin approval'), 'alert-type' => 'info'];
    
        return redirect()->back()->with($notification);
    }
    
}
