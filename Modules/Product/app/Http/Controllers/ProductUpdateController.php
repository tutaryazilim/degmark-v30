<?php

namespace Modules\Product\app\Http\Controllers;

use Exception;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Traits\GlobalMailTrait;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Modules\Product\app\Models\ProductUpdate;
use Modules\Product\app\Models\ProductHistory;
use Modules\Product\app\Models\ProductCategory;

class ProductUpdateController extends Controller {
    use GlobalMailTrait;
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('update.product.management');
        $query = ProductUpdate::query();
        $query->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'subCategory:id,name']);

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
                ->orWhereHas('author', function ($query) use ($searchTerm) {
                    $query->Where('name', 'like', $searchTerm)
                        ->OrWhere('email', 'like', $searchTerm)
                        ->OrWhere('address', 'like', $searchTerm)
                        ->OrWhere('phone', 'like', $searchTerm);
                })
                ->orWhereHas('category', function ($query) use ($searchTerm) {
                    $query->Where('name', 'like', $searchTerm)
                        ->OrWhere('slug', 'like', $searchTerm)
                        ->OrWhere('seo_title', 'like', $searchTerm)
                        ->OrWhere('seo_description', 'like', $searchTerm);
                })
                ->orWhereHas('subCategory', function ($query) use ($searchTerm) {
                    $query->Where('name', 'like', $searchTerm)
                        ->OrWhere('slug', 'like', $searchTerm)
                        ->OrWhere('seo_title', 'like', $searchTerm)
                        ->OrWhere('seo_description', 'like', $searchTerm);
                });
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
        return view('product::update_products.index', compact('products', 'categories'));
    }
    public function show($id) {
        checkAdminHasPermissionAndThrowException('update.product.management');
        $product = ProductUpdate::with([
            'category',
            'subCategory',
            'category.categoryOptions',
        ])->findOrFail($id);

        return view('product::update_products.show', compact('product'));
    }
    public function download($id) {
        checkAdminHasPermissionAndThrowException('update.product.management');
        try {
            $product = ProductUpdate::findOrFail($id);
            $response = $product->download();
            if (isset($response->type) && $response->type == "error") {
                throw new Exception($response->message);
            }
            return $response;
        } catch (Exception $e) {
            info($e->getMessage());
            return redirect()->back();
        }
    }
    public function statusUpdate(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('update.product.management');
        $rules = [
            'status' => [
                'required',
                'string',
                'max:255',
                Rule::in([ProductUpdate::STATUS_APPROVED, ProductUpdate::STATUS_REJECTED]),
            ],
        ];

        if ($request->status == ProductUpdate::STATUS_REJECTED) {
            $rules['reason'] = 'required|string|max:255';
        } else {
            $rules['reason'] = 'nullable|string|max:255';
        }

        $messages = [
            'reason.required' => __('Please provide a reason.'),
            'reason.string'   => __('The reason for must be a valid string.'),
            'reason.max'      => __('The reason for cannot exceed 255 characters.'),

            'status.required' => __('Status is required.'),
            'status.string'   => __('The Status for must be a valid string.'),
            'status.max'      => __('The Status for cannot exceed 255 characters.'),
            'status.in'       => __('The selected status is invalid'),
        ];

        $request->validate($rules, $messages);

        $status = $request->status;
        $alert_message = __('Something went wrong, please try again');
        $alert_type = 'error';

        DB::beginTransaction();

        try {
            $productUpdate = ProductUpdate::findOrFail($id);
            $product = $productUpdate->product;

            switch ($status) {
            case ProductUpdate::STATUS_APPROVED:

                $updated = false;
                $productClone = clone $product;

                $product->title = $productUpdate->title;
                $product->description = $productUpdate->description;
                $product->options = $productUpdate->options;
                $product->version = $productUpdate->version;
                $product->demo_link = $productUpdate->demo_link;
                $product->tags = $productUpdate->tags;

                if ($productUpdate->regular_price) {
                    $product->regular_price = $productUpdate->regular_price;
                }

                if ($productUpdate->extended_price) {
                    $product->extended_price = $productUpdate->extended_price;
                }

                if ($productUpdate->thumbnail) {
                    $product->thumbnail = $productUpdate->thumbnail;
                }

                if ($productUpdate->preview_image) {
                    $product->preview_image = $productUpdate->preview_image;
                }

                if ($productUpdate->preview_video) {
                    $product->preview_video = $productUpdate->preview_video;
                }

                if ($productUpdate->preview_audio) {
                    $product->preview_audio = $productUpdate->preview_audio;
                }

                if ($productUpdate->main_file) {
                    $product->main_file = $productUpdate->main_file;
                    $product->last_update_at = Carbon::now();
                    $updated = true;
                }

                if ($productUpdate->screenshots) {
                    $product->screenshots = $productUpdate->screenshots;
                }
                $product->update();

                if ($productUpdate->thumbnail) {
                    $productClone->deleteThumbnail();
                }

                if ($productUpdate->preview_image) {
                    $productClone->deletePreviewImage();
                }

                if ($productUpdate->preview_video) {
                    $productClone->deletePreviewVideo();
                }

                if ($productUpdate->preview_audio) {
                    $productClone->deletePreviewAudio();
                }

                if ($productUpdate->main_file) {
                    $productClone->deleteMainFile();
                }

                if ($productUpdate->screenshots) {
                    $productClone->deleteScreenshots();
                }

                $productHistory = new ProductHistory();
                $productHistory->admin_id = auth()->guard('admin')->id();
                $productHistory->product_id = $product->id;
                $productHistory->title = ProductHistory::TITLE_UPDATE_APPROVED;
                $productHistory->save();

                $productUpdate->delete();

                if ($updated) {
                    try {
                        $str_replace = [
                            'author'       => $product->author->name,
                            'product_name' => $product->title,
                            'product_link' => $product->getLink(),
                        ];
                        [$subject, $message] = $this->fetchEmailTemplate('product_updated', $str_replace);
                        $this->sendMail($product->author->email, $subject, $message);
                    } catch (Exception $e) {
                        info('Error sending email: ' . $e->getMessage());
                    }
                }
                $alert_message = __('The product has been approved');
                $alert_type = 'success';
                break;
            case ProductUpdate::STATUS_REJECTED:
                $productHistory = new ProductHistory();
                $productHistory->admin_id = auth()->guard('admin')->id();
                $productHistory->product_id = $product->id;
                $productHistory->title = ProductHistory::TITLE_UPDATE_REJECTED;
                $productHistory->body = $request->reason ?? null;
                $productHistory->save();

                $productUpdate->deleteFiles();
                $productUpdate->delete();

                try {
                    $str_replace = [
                        'author'           => $product->author->name,
                        'product_name'     => $product->title,
                        'rejection_reason' => $request->reason ?? null,
                    ];

                    [$subject, $message] = $this->fetchEmailTemplate('product_updated_rejection', $str_replace);
                    $this->sendMail($product->author->email, $subject, $message);
                } catch (Exception $e) {
                    info('Error sending email: ' . $e->getMessage());
                }

                $alert_message = __('The product has been rejected');
                $alert_type = 'success';
                break;
            default:
                info('Invalid product status for email: ' . $status);
                break;
            }

            DB::commit();

        } catch (Exception $e) {
            DB::rollback();
            info('Product update failed: ' . $e->getMessage());
        }

        return to_route('admin.update.product.index')->with([
            'alert-type' => $alert_type,
            'message'    => $alert_message,
        ]);
    }
    public function destroy(ProductUpdate $productUpdate) {
        checkAdminHasPermissionAndThrowException('update.product.management');
        $productUpdate->deleteFiles();
        $productUpdate->delete();
        return to_route('admin.update.product.index')->with(['alert-type' => 'success', 'message' => __('Deleted Successfully')]);
    }
}
