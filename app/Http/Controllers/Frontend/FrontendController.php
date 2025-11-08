<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Modules\GlobalSetting\app\Models\CustomPagination;
use Modules\Product\app\Models\Product;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductComment;
use Modules\Product\app\Models\ProductReview;

class FrontendController extends Controller {
    public function products(Request $request) {
        $query = Product::query();

        $query->select('id', 'user_id', 'product_category_id', 'title', 'slug', 'thumbnail', 'preview_image', 'demo_link', 'regular_price', 'status')->with(['category:id,slug,name,fee_type,regular_buyer_fee', 'author:id,name'])->approved()->withAvg(['reviews' => function ($query) {
            $query->active();
        }], 'rating')
            ->withCount(['reviews' => function ($query) {
                $query->active();
            }])->withCount(['order_items' => function ($query) {
            $query->whereRelation('order', 'payment_status', OrderStatus::COMPLETED);
        }]);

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
                ->OrWhere('extended_price', 'like', $searchTerm);
        });

        switch ($request?->orderby) {
        case 'oldest':
            $query->orderBy('id');
            break;
        case 'rating':
            $query->orderByDesc('reviews_avg_rating');
            break;
        case 'price':
            $query->orderBy('regular_price');
            break;
        case 'price-desc':
            $query->orderByDesc('regular_price');
            break;
        default:
            $query->orderByDesc('id');
            break;
        }

        if ($request->min_price) {
            $query->where('regular_price', '>=', $request->min_price);
        }

        if ($request->max_price) {
            $query->where('regular_price', '<=', $request->max_price);
        }

        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        });

        $query->when($request->filled('tag'), function ($query) use ($request) {
            $tag = $request->tag;
            $query->whereJsonContains('tags', [['value' => $tag]]);
        });

        $products = $query->filterByVendor()->paginate(6);

        $min_price = $request->min_price ?? 0;

        $get_max_product_price = Product::with('category')->orderBy('regular_price', 'DESC')->first();

        $max_price_with_fee = $get_max_product_price ? $get_max_product_price->regular_price + $get_max_product_price->category->regular_buyer_fee : 0;

        $get_max_product_price = Product::OrderBy('regular_price', 'DESC')->first();

        if ($request->max_price) {
            $max_price = $request->max_price;
        } else if ($get_max_product_price) {
            $max_price = $get_max_product_price?->getRegularPrice();
        } else {
            $max_price = 0;
        }

        $product_max_price = $get_max_product_price?->getRegularPrice() ?? 0;

        $categories = ProductCategory::select('slug', 'image', 'name')->active()->latest()->withCount(['products' => function ($q) {
            $q->approved()->filterByVendor();
        }])->get();

        return view('frontend.pages.product.index', compact('products', 'min_price', 'max_price', 'product_max_price', 'categories'));
    }
    public function show_product(Request $request, $slug) {
        $product = Product::whereSlug($slug)->with([
            'category', 'subCategory',
            'order_items' => fn($query) => $query->select('user_id', 'product_id')->whereRelation('order', 'payment_status', OrderStatus::COMPLETED),
        ])->withCount([
            'comments' => function ($query) {
                $query->active();
            },
            'reviews'  => function ($query) {
                $query->active();
            },
        ])->withCount(['order_items' => function ($query) {
            $query->whereRelation('order', 'payment_status', OrderStatus::COMPLETED);
        }])->approved()->filterByVendor()->firstOrFail();

        $order_user_id_list = $product->order_items->pluck('user_id')->toArray();

        $customPagination = cache()->get('CustomPagination');

        $comment_per_age = $customPagination?->product_comment ?? CustomPagination::where('section_name', 'Product Comment')->value('item_qty');
        $product_comments = ProductComment::where('product_id', $product?->id)->active()->paginate($comment_per_age);

        $review_per_age = $customPagination?->product_reviews ?? CustomPagination::where('section_name', 'Product Reviews')->value('item_qty');
        $product_reviews = ProductReview::where('product_id', $product?->id)->active()->paginate($review_per_age);

        $related_products = Product::with('category', 'author')
            ->where('id', '!=', $product?->id)
            ->approved()
            ->withAvg(['reviews' => fn($q) => $q->active()], 'rating')
            ->withCount(['reviews' => fn($q) => $q->active()])
            ->withCount('order_items')
            ->filterByVendor()
            ->orderByRaw("product_category_id = ? DESC", [$product?->product_category_id]) // prioritize same category
            ->latest()
            ->limit(4)
            ->get();

        return view('frontend.pages.product.details', compact('product', 'order_user_id_list', 'related_products', 'product_comments', 'product_reviews'));
    }
    public function author_profile(Request $request, $username) {
        $author = User::where('username', $username)->active()->author()->verify()->unbanned()->first();
        return view('frontend.pages.author.index', compact('author'));
    }
    public function author_portfolio(Request $request, $username) {
        $author = User::where('username', $username)->active()->author()->verify()->unbanned()->first();
        $products = Product::select('id', 'user_id', 'product_category_id', 'title', 'slug', 'thumbnail', 'preview_image', 'demo_link', 'regular_price', 'status')->with(['category:id,slug,name,fee_type,regular_buyer_fee', 'author:id,name'])->approved()->withAvg(['reviews' => function ($query) {
            $query->active();
        }], 'rating')
            ->withCount(['reviews' => function ($query) {
                $query->active();
            }])->withCount('order_items')->where('user_id', $author->id)->filterByVendor()->latest()->paginate(6);

        return view('frontend.pages.author.portfolio', compact('author', 'products'));
    }
}
