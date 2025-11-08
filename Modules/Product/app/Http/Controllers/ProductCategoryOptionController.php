<?php

namespace Modules\Product\app\Http\Controllers;

use App\Enums\RedirectType;
use Illuminate\Http\Request;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductCategoryOption;
use Modules\Product\app\Http\Requests\ProductCategoryOptionRequest;

class ProductCategoryOptionController extends Controller {
    use RedirectHelperTrait;
    public function index(Request $request) {
        $query = ProductCategoryOption::query()->with('category:id,name');

        $query->when($request->filled('keyword'), function ($qa) use ($request) {
            $qa->where('name', 'like', '%' . $request->keyword . '%')->orWhereHas('category', function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->keyword . '%');
            });
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $categoryOptions = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $categoryOptions = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        return view('product::categories.category-options.index', ['categoryOptions' => $categoryOptions]);
    }

    public function create() {
        $categories = ProductCategory::active()->get();
        return view('product::categories.category-options.create', ['categories' => $categories]);
    }

    public function store(ProductCategoryOptionRequest $request) {
        if (count($request->options) < 1) {
            $notification = [
                'message'    => __('The Options is required'),
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($notification);
        }

        $request->merge(['options' => array_values($request->options)]);

        ProductCategoryOption::create($request->validated());
        return $this->redirectWithMessage(RedirectType::CREATE->value, 'admin.category-options.index');
    }

    public function edit(ProductCategoryOption $categoryOption) {
        $categories = ProductCategory::get();
        return view('product::categories.category-options.edit', [
            'categoryOption' => $categoryOption,
            'categories'     => $categories,
        ]);
    }

    public function update(ProductCategoryOptionRequest $request, ProductCategoryOption $categoryOption) {
        if (count($request->options) < 1) {
            $notification = [
                'message'    => __('The Options is required'),
                'alert-type' => 'error',
            ];
            return redirect()->back()->with($notification);
        }
        $request->merge(['options' => array_values($request->options)]);
        $categoryOption->update($request->validated());
        return $this->redirectWithMessage(RedirectType::UPDATE->value, 'admin.category-options.index');
    }

    public function destroy(ProductCategoryOption $categoryOption) {
        $categoryOption->delete();
        return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.category-options.index');
    }
    public function statusUpdate($id) {
        $option = ProductCategoryOption::find($id);
        $columnName = request()->get('column');
        $option->update([$columnName => !$option->$columnName]);
        return response()->json(['success' => true, 'message' => __('Updated Successfully')]);
    }
}
