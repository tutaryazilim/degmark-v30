<?php

namespace Modules\Product\app\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PlanUsageTracker;
use App\Traits\GlobalMailTrait;
use App\Traits\RedirectHelperTrait;
use Exception;
use Illuminate\Http\Request;
use Modules\Product\app\Models\Product;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductHistory;

class ReviewProductController extends Controller {
    use RedirectHelperTrait, GlobalMailTrait;
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('product.review.management');
        $query = Product::query();
        $query->whereRelation('author', 'is_admin', '!=', 1)->with(['category:id,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'subCategory:id,name'])->whereIn('status',[Product::STATUS_PENDING, Product::STATUS_RESUBMITTED, Product::STATUS_SOFT_REJECTED]);

        $query->when($request->filled('keyword'), function ($qa) {
            $searchTerm = '%' . request('keyword') . '%';
            $qa->where('id', 'like', $searchTerm)
                ->OrWhere('title', 'like', $searchTerm)
                ->OrWhere('slug', 'like', $searchTerm)
                ->OrWhere('description', 'like', $searchTerm)
                ->OrWhere('options', 'like', $searchTerm)
                ->OrWhere('demo_link', 'like', $searchTerm)
                ->OrWhere('tags', 'like', $searchTerm)
                ->OrWhere('regular_price', 'like', $searchTerm)
                ->OrWhere('extended_price', 'like', $searchTerm)
                ->OrWhere('seo_title', 'like', $searchTerm)
                ->OrWhere('seo_description', 'like', $searchTerm);
        });

        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        });
        $query->when($request->filled('user'), function ($q) use ($request) {
            $q->where('user_id', $request->user);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $products = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $products = $query->orderBy('id', $orderBy)->paginate(10)->withQueryString();
        }

        $categories = ProductCategory::select('name', 'slug')->active()->latest()->get();
        $title = __('Review Products');
        return view('product::review_products.index', compact('products', 'categories', 'title'));
    }
    public function show($slug) {
        checkAdminHasPermissionAndThrowException('product.review.management');
        $product = Product::whereRelation('author', 'is_admin', '!=', 1)->whereSlug($slug)->with([
            'category',
            'subCategory',
            'category.categoryOptions',
            'histories',
            'admin_latest_review',
        ])->whereIn('status',[Product::STATUS_PENDING, Product::STATUS_RESUBMITTED, Product::STATUS_SOFT_REJECTED])->firstOrFail();

        $admin_user = adminAuth();
        $can_not_review =
        $product->admin_latest_review &&
        $product->admin_latest_review?->status &&
        !$admin_user?->is_super_admin &&
        $product?->admin_latest_review?->admin_id == $admin_user?->id;

        return view('product::review_products.show', compact('product','can_not_review'));
    }
    public function statusUpdate(Request $request, $slug) {
        checkAdminHasPermissionAndThrowException('product.review.management');
        $item = Product::whereRelation('author', 'is_admin', '!=', 1)->with('admin_latest_review')->whereSlug($slug)->whereIn('status',[Product::STATUS_PENDING, Product::STATUS_RESUBMITTED, Product::STATUS_SOFT_REJECTED])->firstOrFail();

        $admin_user = adminAuth();

        if (
            $item->admin_latest_review &&
            $item->admin_latest_review?->status &&
            !$admin_user?->is_super_admin &&
            $item?->admin_latest_review?->admin_id == $admin_user?->id) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('You have already reviewed this product.')]);
        }

        $rules = [
            'status' => ['required', 'integer', 'min:1', 'max:6'],
        ];

        if (in_array($request->status, [Product::STATUS_PENDING, Product::STATUS_RESUBMITTED, Product::STATUS_APPROVED])) {
            $rules['reason'] = 'nullable|string|max:255';
        } else {
            $rules['reason'] = 'required|string|max:255';
        }

        $messages = [
            'reason.required' => __('Please provide a reason.'),
            'reason.string'   => __('The reason for must be a valid string.'),
            'reason.max'      => __('The reason for cannot exceed 255 characters.'),

            'status.required' => __('Status is required.'),
            'status.integer'  => __('Status must be a valid number.'),
            'status.min'      => __('Invalid status value.'),
            'status.max'      => __('Invalid status value.'),
        ];

        $request->validate($rules, $messages);

        $status = $request->status;
        $reason = $request->reason ?? null;
        $was_approved = false;

        switch ($request->status) {
        case Product::STATUS_SOFT_REJECTED:
            $title = ProductHistory::TITLE_SOFT_REJECTION;
            $success = __('The product has been soft rejected');

            $str_replace = [
                'author'           => $item->author->name,
                'product_name'     => $item->title,
                'rejection_reason' => $reason,
            ];

            [$subject, $message] = $this->fetchEmailTemplate('product_soft_rejection', $str_replace);
            break;
        case Product::STATUS_HARD_REJECTED:
            $title = ProductHistory::TITLE_HARD_REJECTION;
            $success = __('The product has been rejected');

            $str_replace = [
                'author'           => $item->author->name,
                'product_name'     => $item->title,
                'rejection_reason' => $reason,
            ];

            [$subject, $message] = $this->fetchEmailTemplate('product_hard_rejection', $str_replace);
            break;
        case Product::STATUS_APPROVED:
            $title = $item->isPending() ? ProductHistory::TITLE_SUBMISSION_APPROVED : ProductHistory::TITLE_RESUBMISSION_APPROVED;
            $success = __('The product has been approved');

            $str_replace = [
                'author'       => $item->author->name,
                'product_name' => $item->title,
                'product_link' => $item->getLink(),
            ];
            [$subject, $message] = $this->fetchEmailTemplate('product_approved', $str_replace);

            if (is_subscription() && !$item->was_approved) {
                $was_approved = true;
                $item->author->plan_usage_tracker->increment('used_upload_count', 1);
            }

            break;
        default:
            info('Invalid product status for email: ' . $status);
            break;
        }

        $itemHistory = new ProductHistory();
        $itemHistory->admin_id = auth()->guard('admin')->id();
        $itemHistory->product_id = $item->id;
        $itemHistory->title = $title;
        $itemHistory->body = $reason;

        if($admin_user?->is_super_admin){
            $item?->histories()->update(['status' => 0]);
        }else{
            $itemHistory->status = 1;
        }
        $itemHistory->save();

        $item->was_approved = $was_approved;
        $item->status = $status;
        $item->update();

        try {
            $this->sendMail($item->author->email, $subject, $message);
        } catch (Exception $e) {
            info('Error sending email: ' . $e->getMessage());
        }

        return redirect()->route('admin.review.products.index')->with(['alert-type' => 'success', 'message' => $success]);
    }
}
