<?php

namespace Modules\Product\app\Http\Controllers;

use App\Enums\RedirectType;
use Illuminate\Support\Arr;
use Illuminate\Http\Request;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Http\Requests\ProductCategoryRequest;

class ProductCategoryController extends Controller {
    use RedirectHelperTrait;

    private $setting;
    public function __construct(){
        $this->setting = cache()->get('setting');
    }
    public function index(Request $request) {
        $query = ProductCategory::query();

        $query->when($request->filled('keyword'), function ($qa) use ($request) {
            $qa->where('name', 'like', '%' . $request->keyword . '%');
            $qa->orWhere('seo_title', 'like', '%' . $request->keyword . '%');
            $qa->orWhere('seo_description', 'like', '%' . $request->keyword . '%');
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $categories = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $categories = $query->orderBy('id', $orderBy)->paginate()->withQueryString();
        }

        return view('product::categories.index', ['categories' => $categories]);
    }

    public function create() {
        return view('product::categories.create');
    }

    public function store(ProductCategoryRequest $request) {
        $validatedData = $request->validated();

        if (isset($validatedData['max_preview_file_size'])) {
            $validatedData['max_preview_file_size'] = megabytesToBytes($validatedData['max_preview_file_size']); // Convert MB to Bytes
    
            if ($validatedData['max_preview_file_size'] > $this->setting->max_upload_file_size) {
                return redirect()->back()->with(['message' => __('The preview file size cannot be greater than the max upload file size'),'alert-type' => 'error']);
            }
        }
        $category = ProductCategory::create($validatedData);

        if ($category && $request->hasFile('image')) {
            $file_name = file_upload($request->image, 'uploads/custom-images/');
            $category->image = $file_name;
        }

        // Assign main file types
        $main_file_types = collect(json_decode($validatedData['main_file_types']))->pluck('value')->implode(',');
        $category->main_file_types = $main_file_types;

        // Save image and file types
        $category->save();

        return $this->redirectWithMessage(RedirectType::CREATE->value,'admin.categories.index');
    }

    public function edit(ProductCategory $category) {
        return view('product::categories.edit',compact('category'));
    }

    public function update(ProductCategoryRequest $request, ProductCategory $category) {
        $validatedData = $request->validated();

        if (isset($validatedData['max_preview_file_size'])) {
            $validatedData['max_preview_file_size'] = megabytesToBytes($validatedData['max_preview_file_size']); // Convert MB to Bytes
    
            if ($validatedData['max_preview_file_size'] > $this->setting->max_upload_file_size) {
                return redirect()->back()->with(['message' => __('The preview file size cannot be greater than the max upload file size'),'alert-type' => 'error']);
            }
        }
        // Handle image upload if provided
        if ($category && !empty($request->image)) {
            $file_name = file_upload($request->image, 'uploads/custom-images/', $category->image);
            $category->image = $file_name;
        }
        // Assign main file types
        $main_file_types = collect(json_decode($validatedData['main_file_types']))->pluck('value')->implode(',');
        $category->main_file_types = $main_file_types;

        // Save image and file types
        $category->save();

        $category->update(Arr::except($validatedData, ['image','main_file_types']));

        return $this->redirectWithMessage(RedirectType::UPDATE->value,'admin.categories.index');
    }
    
    public function destroy(ProductCategory $category) {
        if ($category->products->count() > 0) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('The selected category has products, it cannot be deleted')]);
        }
        if ($category->subCategories->count() > 0) {
            return redirect()->back()->with(['alert-type' => 'error', 'message' => __('The selected category has subCategories, it cannot be deleted')]);
        }
        if ($category?->image) {
            if (file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }
        }
        $category->delete();

        return $this->redirectWithMessage(RedirectType::DELETE->value,'admin.categories.index');
    }
    public function statusUpdate($id) {
        $category = ProductCategory::find($id);
        $category->update(['status' => !$category->status]);
        return response()->json(['success' => true, 'message' => __('Updated Successfully')]);
    }
}
