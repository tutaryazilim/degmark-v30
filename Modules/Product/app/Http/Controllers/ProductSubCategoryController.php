<?php

namespace Modules\Product\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\Request;
use Modules\Product\app\Http\Requests\ProductSubCategoryRequest;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductSubCategory;

class ProductSubCategoryController extends Controller {
    use RedirectHelperTrait;
    public function index(Request $request) {
        $query = ProductSubCategory::query()->with('category:id,name');

        $query->when($request->filled('keyword'), function ($qa) use ($request) {
            $qa->where('name', 'like', '%' . $request->keyword . '%')
            ->orWhere('seo_title', 'like', '%' . $request->keyword . '%')
            ->orWhere('seo_description', 'like', '%' . $request->keyword . '%')
            ->orWhereHas('category', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->keyword . '%');
            });
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $subCategories = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $subCategories = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        return view('product::categories.sub-categories.index', ['subCategories' => $subCategories]);
    }

    public function create() {
        $categories = ProductCategory::active()->get();
        return view('product::categories.sub-categories.create', ['categories' => $categories]);
    }

    public function store(ProductSubCategoryRequest $request) {
        ProductSubCategory::create($request->validated());
        return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.sub-categories.index');
    }

    public function edit(ProductSubCategory $subCategory) {
        $categories = ProductCategory::get();
        return view('product::categories.sub-categories.edit', [
            'subCategory' => $subCategory,
            'categories'  => $categories,
        ]);
    }

    public function update(ProductSubCategoryRequest $request, ProductSubCategory $subCategory) {

        $subCategory->update($request->validated());
        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.sub-categories.index');
    }

    public function destroy(ProductSubCategory $subCategory) {
        if ($subCategory->products->count() > 0) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('The selected sub category has items, it cannot be deleted')]);
        }
        $subCategory->delete();
        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.sub-categories.index');
    }
    public function statusUpdate($id) {
        $category = ProductSubCategory::find($id);
        $category->update(['status' => !$category->status]);
        return response()->json(['success' => true, 'message' => __('Updated Successfully')]);
    }
}
