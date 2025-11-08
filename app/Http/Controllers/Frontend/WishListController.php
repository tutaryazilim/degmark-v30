<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\OrderStatus;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Modules\Product\app\Models\Product;
use Modules\GlobalSetting\app\Models\CustomPagination;

class WishListController extends Controller {
    public function index(Request $request) {
        $query = Product::query();
        $user = userAuth();
        $query->select('id', 'user_id', 'product_category_id', 'product_sub_category_id', 'title', 'slug', 'thumbnail','preview_type', 'preview_image', 'preview_audio', 'preview_video', 'demo_link', 'regular_price', 'extended_price', 'status')->with(['category:id,slug,name,fee_type,regular_buyer_fee', 'subCategory:id,slug,name', 'author:id,name'])->withAvg(['reviews' => function ($query) {
            $query->where('status', 1);
        }], 'rating')
            ->withCount(['reviews' => function ($query) {
                $query->where('status', 1);
            }])->withCount(['order_items'=> function ($query) {
                $query->whereRelation('order','payment_status',OrderStatus::COMPLETED);
            }])->whereHas('favoritedBy', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

        $query->when($request->filled('search'), function ($qa) {
            $searchTerm = '%' . request('search') . '%';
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

        $per_age = cache()->get('CustomPagination')?->product_wishlist ?? CustomPagination::where('section_name', 'Product Wishlist')->value('item_qty');

        $products = $query->paginate($per_age);

        return view('frontend.profile.wishlist', compact('products'));
    }
    public function update(Product $product) {
        if (!$product) {
            return response()->json(['success' => false, 'message' => __('Not Found!')]);
        }
        $userFavorites = userAuth()->favoriteProducts();

        if ($userFavorites->where('product_id', $product->id)->exists()) {
            $userFavorites->detach($product);
            return response()->json(['success' => true, 'message' => __('Removed from wishlist!')]);
        } else {
            $userFavorites->attach($product);
            return response()->json(['success' => true, 'message' => __('Added to wishlist!')]);
        }
    }

    public function destroy($slug) {
        $product = Product::whereSlug($slug)->firstOrFail();
        userAuth()->favoriteProducts()->detach($product);
        return redirect()->back()->with(['alert-type' => 'success', 'message' => __('Removed from wishlist!')]);
    }
}
