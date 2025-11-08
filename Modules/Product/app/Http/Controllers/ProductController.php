<?php

namespace Modules\Product\app\Http\Controllers;

use Exception;
use Carbon\Carbon;
use App\Models\User;
use App\Enums\RedirectType;
use Illuminate\Http\Request;
use App\Traits\GlobalMailTrait;
use Illuminate\Support\Facades\DB;
use App\Traits\RedirectHelperTrait;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Modules\Product\app\Models\Product;
use Modules\Product\app\Models\UploadedFile;
use Modules\Product\app\Models\ProductHistory;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductSubCategory;
use Modules\Product\app\Http\Requests\ProductRequest;

class ProductController extends Controller {
    use RedirectHelperTrait, GlobalMailTrait;
    private $imageMimeTypes = ['image/png', 'image/jpg', 'image/jpeg'];

    private $videoMimeTypes = ['video/mp4', 'video/webm'];

    private $audioMimeTypes = ['audio/mpeg', 'audio/wav'];

    private $author;

    private $setting;
    private $public_dir_path;

    public function __construct() {
        $this->setting = cache()->get('setting');
        $this->public_dir_path = Product::PUBLIC_DIR;
    }
    public function index(Request $request) {
        checkAdminHasPermissionAndThrowException('product.view');
        $query = Product::query();
        $query->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'subCategory:id,name', 'author:id,name,is_admin']);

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

        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $products = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $products = $query->orderBy('id', $orderBy)->paginate(10)->withQueryString();
        }

        $categories = ProductCategory::select('name', 'slug')->active()->latest()->get();

        return view('product::index', compact('products', 'categories'));
    }
    public function admin_products(Request $request) {
        checkAdminHasPermissionAndThrowException('product.view');
        $query = Product::query();
        $query->whereRelation('author', 'is_admin','=',1)->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'subCategory:id,name']);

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

        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $products = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $products = $query->orderBy('id', $orderBy)->paginate(10)->withQueryString();
        }

        $categories = ProductCategory::select('name', 'slug')->active()->latest()->get();

        $title = __('Admin Products');

        return view('product::author_products', compact('products', 'categories', 'title'));
    }
    public function seller_products(Request $request) {
        checkAdminHasPermissionAndThrowException('product.view');
        $query = Product::query();
        $query->whereRelation('author', 'is_admin','!=',1)->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'subCategory:id,name']);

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

        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        });

        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $orderBy = $request->filled('order_by') && $request->order_by == 1 ? 'asc' : 'desc';

        if ($request->filled('par-page')) {
            $products = $request->get('par-page') == 'all' ? $query->orderBy('id', $orderBy)->get() : $query->orderBy('id', $orderBy)->paginate($request->get('par-page'))->withQueryString();
        } else {
            $products = $query->orderBy('id', $orderBy)->paginate(10)->withQueryString();
        }

        $categories = ProductCategory::select('name', 'slug')->active()->latest()->get();

        $title = __('Seller Products');

        return view('product::author_products', compact('products', 'categories', 'title'));
    }
    public function create(Request $request) {
        checkAdminHasPermissionAndThrowException('product.create');
        $this->author = $this->getAdminUser();

        $query = $request->query('category');
        $category = ProductCategory::with(['subCategories' => function ($q) {
            $q->active()->select('id', 'product_category_id', 'name', 'slug');
        }, 'categoryOptions' => function ($q) {
            $q->active()->select('id', 'product_category_id', 'name', 'type', 'options', 'is_required');
        }])->whereSlug($query)->first();
        if (!$category) {
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.products.index');
        }

        $uploadFiles = UploadedFile::where('user_id', $this->author->id)->where('product_category_id', $category->id)->get();

        return view('product::create', compact('category', 'uploadFiles'));
    }

    public function store(ProductRequest $request) {
        checkAdminHasPermissionAndThrowException('product.store');
        try {
            $this->author = $this->getAdminUser();

            $category = ProductCategory::where('slug', $request->product_category_id)->with('categoryOptions')->firstOrFail();
            $options = $this->handleItemOptions($request, $category);

            $subCategory = null;
            if ($request->has('product_sub_category_id') && $request->product_sub_category_id) {
                $subCategory = ProductSubCategory::where('slug', $request->product_sub_category_id)->firstOrFail();
            }

            try {
                $itemFiles = $this->handleItemFiles($request, $category);
            } catch (Exception $e) {
                info($e->getMessage());
                return redirect()->back()->withInput()->with(['alert-type'=>'error','message'=>$e->getMessage()]);
            }
            $thumbnail = $itemFiles->thumbnail;
            $previewType = $itemFiles->preview_type;
            $previewImage = $itemFiles->preview_image;
            $previewVideo = $itemFiles->preview_video;
            $previewAudio = $itemFiles->preview_audio;
            $mainFile = $itemFiles->main_file;
            $screenshots = $itemFiles->screenshots;

            $itemFilesValues = collect([
                $itemFiles->thumbnail,
                $itemFiles->preview_type,
                $itemFiles->preview_image,
                $itemFiles->preview_video,
                $itemFiles->preview_audio,
                $itemFiles->main_file,
            ])->filter();

            if ($itemFilesValues->unique()->count() !== $itemFilesValues->count()) {
                return redirect()->back()->with(['alert-type' => 'error', 'message' => __('You cannot use the same file in two different fields')]);
            }

            $regularPrice = $request->regular_license_price;
            $extendedPrice = $request->extended_license_price;

            DB::beginTransaction();

            $item = new Product();
            $item->user_id = $this->author->id;
            $item->title = $request->title;
            $item->slug = $request->slug;
            $item->description = $request->description;
            $item->product_category_id = $category->id;
            $item->product_sub_category_id = $subCategory ? $subCategory->id : null;
            $item->options = $options;
            $item->version = $request->version;
            $item->demo_link = $request->demo_link;
            $item->tags = $request->tags;
            $item->thumbnail = $thumbnail;
            $item->preview_type = $previewType;
            $item->preview_image = $previewImage;
            $item->preview_video = $previewVideo;
            $item->preview_audio = $previewAudio;
            $item->main_file = $mainFile;
            $item->screenshots = $screenshots;
            $item->regular_price = $regularPrice;
            $item->extended_price = $extendedPrice;
            $item->price_updated_at = Carbon::now();
            $item->is_trending = $request->is_trending;
            $item->is_best_selling = $request->is_best_selling;
            $item->was_approved = true;
            $item->status = $request->status;

            $timezone = cache()->get('setting')?->timezone ?? config('app.timezone');

            $item->is_featured = $request->is_featured;
            $item->is_featured_at = $request->is_featured ? Carbon::parse($request->is_featured_at, $timezone) : null;

            $item->save();


            $itemHistoryTitle = __('Created by Admin');
            $itemHistoryMessage = __('A new product has been added by an administrator.');
            $this->createProductHistory($item->user_id,$item->id, $itemHistoryTitle, $itemHistoryMessage);

            $this->handleFileDeletionAfterInsert($request);

            DB::commit();

            $this->handleMoveFiles($item);

            return to_route('admin.products.index')->with(['alert-type' => 'success', 'message' => __('Your item has been added successfully.')]);

        } catch (Exception $e) {
            DB::rollback();
            info($e->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.products.index');
        }
    }

    public function edit($id) {
        checkAdminHasPermissionAndThrowException('product.edit');

        $product = Product::where('id', $id)->with([
            'category',
            'subCategory',
            'category.categoryOptions',
        ])->firstOrFail();
        $category = $product->category;

        $uploadFiles = UploadedFile::where('user_id', $product->user_id)->where('product_category_id', $product->category->id)->get();

        return view('product::edit', compact('product', 'category', 'uploadFiles'));
    }
    public function show($id) {
        checkAdminHasPermissionAndThrowException('product.view');
        $product = Product::where('id', $id)->with([
            'category',
            'subCategory',
            'histories',
        ])->firstOrFail();

        return view('product::show', compact('product'));
    }

    public function update(ProductRequest $request, $id) {
        checkAdminHasPermissionAndThrowException('product.update');
        try {
            $item = Product::where('id', $id)->firstOrFail();

            $category = $item->category->load('categoryOptions');

            $options = $this->handleItemOptions($request, $category);

            $itemFiles = $this->handleItemFiles($request, $category, false);
            $thumbnail = $itemFiles->thumbnail;
            $previewImage = $itemFiles->preview_image;
            $previewVideo = $itemFiles->preview_video;
            $previewAudio = $itemFiles->preview_audio;
            $mainFile = $itemFiles->main_file;
            $screenshots = $itemFiles->screenshots;

            $itemFilesValues = collect([
                $itemFiles->thumbnail,
                $itemFiles->preview_type,
                $itemFiles->preview_image,
                $itemFiles->preview_video,
                $itemFiles->preview_audio,
                $itemFiles->main_file,
            ])->filter();

            if ($itemFilesValues->unique()->count() !== $itemFilesValues->count()) {
                return redirect()->back()->with(['alert-type' => 'error', 'message' => __('You cannot use the same file in two different fields')]);
            }

            DB::beginTransaction();

            $slug = $item->slug;

            $itemClone = clone $item;

            $item->title = $request->title;
            $item->slug = $slug;
            $item->description = $request->description;
            $item->options = $options;
            $item->version = $request->version;
            $item->demo_link = $request->demo_link;
            $item->tags = $request->tags;

            if ($thumbnail) {
                $item->thumbnail = $thumbnail;
            }

            if ($previewImage) {
                $item->preview_image = $previewImage;
            }

            if ($previewVideo) {
                $item->preview_video = $previewVideo;
            }

            if ($previewAudio) {
                $item->preview_audio = $previewAudio;
            }

            if ($mainFile) {
                $item->main_file = $mainFile;
                if ($request->status) {
                    $item->last_update_at = Carbon::now();
                }
            }

            if ($screenshots) {
                $item->screenshots = $screenshots;
            }
            $regularPrice = $request->regular_license_price;
            $extendedPrice = $request->extended_license_price;

            if ($regularPrice != $item->regular_price || $extendedPrice != $item->extended_price) {
                $priceUpdatedAt = Carbon::now();
            } else {
                $priceUpdatedAt = $item->price_updated_at;
            }

            $item->regular_price = $regularPrice;
            $item->extended_price = $extendedPrice;
            $item->price_updated_at = $priceUpdatedAt;
            $item->is_trending = $request->is_trending;
            $item->is_best_selling = $request->is_best_selling;
            $item->status = $request->status;

            $timezone = cache()->get('setting')?->timezone ?? config('app.timezone');

            $item->is_featured = $request->is_featured;
            $item->is_featured_at = $request->is_featured ? Carbon::parse($request->is_featured_at, $timezone) : null;

            if (is_subscription() && !$item->was_approved && $request->status == 4) {
                update_plan_usage_tracker($item->author, 0, 0, 0);
                $item->was_approved = true;
                $item->author->plan_usage_tracker->increment('used_upload_count', 1);
            }

            $item->update();

            $item?->histories()->update(['status' => 0]);

            $itemHistoryTitle = __('Updated by Admin');
            $itemHistoryMessage = __('The product details have been modified by an administrator.');
            $this->createProductHistory($item->user_id,$item->id, $itemHistoryTitle, $itemHistoryMessage);

            $this->handleFileDeletionAfterInsert($request, $itemClone);

            DB::commit();

            $this->handleMoveFiles($item);

            return to_route('admin.products.index')->with(['alert-type' => 'success', 'message' => __('Your item has been updated successfully')]);

        } catch (Exception $e) {
            DB::rollback();
            info($e->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.products.index');
        }
    }
    public function destroy(Request $request, $id) {
        checkAdminHasPermissionAndThrowException('product.delete');
        $request->validate([
            'deletion_reason' => 'required|string|max:255',
        ], [
            'deletion_reason.required' => __('Please provide a reason for deletion.'),
            'deletion_reason.string'   => __('The reason for deletion must be a valid string.'),
            'deletion_reason.max'      => __('The reason for deletion cannot exceed 255 characters.'),
        ]);
        try {
            $item = Product::where('id', $id)->whereNotIn('status', [Product::STATUS_HARD_REJECTED, Product::STATUS_DELETED])->firstOrFail();
            if ($item->order_items()->exists()) {
                $item->softDelete();
            } else {
                $item->delete();
            }
            $this->author = $this->getAdminUser();

            // Send an email if the current user is not the product author
            if ($this->author->id != $item->user_id) {
                $this->sendDeletionEmail($item, $request->deletion_reason);
            }
            return $this->redirectWithMessage(RedirectType::DELETE->value, 'admin.products.index');
        } catch (Exception $e) {
            info($e->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'admin.products.index');
        }
    }
    protected function sendDeletionEmail($item, $deletionReason) {
        try {
            $str_replace = [
                'author'          => $item->author->name,
                'product_name'    => $item->title,
                'deletion_reason' => $deletionReason,
            ];

            [$subject, $message] = $this->fetchEmailTemplate('product_deleted', $str_replace);
            $this->sendMail($item->author->email, $subject, $message);
        } catch (Exception $e) {
            info('Error sending email: ' . $e->getMessage());
        }
    }
    private function handleItemOptions($request, $category) {
        $options = null;

        if ($category->categoryOptions->count() > 0) {
            $options = [];

            foreach ($category->categoryOptions as $categoryOption) {
                $option = $request->options[$categoryOption->id] ?? null;

                // Ensure $categoryOption->options is an array
                $availableOptions = is_array($categoryOption->options)
                ? $categoryOption->options
                : json_decode($categoryOption->options, true);

                if ($categoryOption->isMultiple()) {
                    $requestOptions = (array) $option; // Ensure it's always an array

                    if ($categoryOption->isRequired() && empty($requestOptions)) {
                        throw new Exception(__(':field Cannot be empty', ['field' => $categoryOption->name]));
                    }

                    foreach ($requestOptions as $requestOption) {
                        if ($requestOption && !in_array($requestOption, $availableOptions)) {
                            throw new Exception(__('Something went wrong, please refresh the page and try again.'));
                        }
                    }
                } else {
                    if ($categoryOption->isRequired() && empty($option)) {
                        throw new Exception(__(':field Cannot be empty', ['field' => $categoryOption->name]));
                    }

                    if ($option && !in_array($option, $availableOptions)) {
                        throw new Exception(__('Something went wrong, please refresh the page and try again.'));
                    }
                }

                if ($option) {
                    // Convert single values to string and multiple values to JSON
                    $options[$categoryOption->name] = is_array($option) ? json_encode($option) : $option;
                }
            }
        }

        return $options;
    }

    private function handleItemFiles($request, $category, $required = true) {
        $response['thumbnail'] = null;
        $response['preview_type'] = 'image';
        $response['preview_image'] = null;
        $response['preview_video'] = null;
        $response['preview_audio'] = null;
        $response['main_file'] = null;
        $response['screenshots'] = null;

        $this->author = $this->getAdminUser();

        if ($request->filled('thumbnail')) {
            $thumbnail = UploadedFile::where('user_id', $this->author->id)->where('id', $request->thumbnail)->notExpired()->first();
            if (!$thumbnail) {
                throw new Exception(__('One or more of the selected files are expired or not exist'));
            }
            if (!in_array($thumbnail->mime_type, $this->imageMimeTypes)) {
                throw new Exception(__('Thumbnail must be the type of JPG or PNG'));
            }
            $response['thumbnail'] = $thumbnail->path;
        } else {
            if ($required) {
                throw new Exception(__('Thumbnail Cannot be empty'));
            }
        }

        if ($category->isFileTypeFileWithImagePreview()) {

            if ($request->filled('preview_image')) {
                $previewImage = UploadedFile::where('user_id', $this->author->id)->where('id', $request->preview_image)->notExpired()->first();
                if (!$previewImage) {
                    throw new Exception(__('One or more of the selected files are expired or not exist'));
                }
                if (!in_array($previewImage->mime_type, $this->imageMimeTypes)) {
                    throw new Exception(__('Preview image must be the type of JPG,JPEG or PNG'));
                }
                if ($previewImage->size > $category->max_preview_file_size) {
                    throw new Exception(__('Preview image max file size is') . ': ' . bytesToMegabytes($category->max_preview_file_size) . __('MB'));
                }
                $response['preview_image'] = $previewImage->path;
            } else {
                if ($required) {
                    throw new Exception(__('Preview image Cannot be empty'));
                }
            }
        }

        if ($category->isFileTypeFileWithVideoPreview()) {
            if ($request->filled('preview_video')) {
                $previewVideo = UploadedFile::where('user_id', $this->author->id)->where('id', $request->preview_video)->notExpired()->first();
                if (!$previewVideo) {
                    throw new Exception(__('One or more of the selected files are expired or not exist'));
                }
                if (!in_array($previewVideo->mime_type, $this->videoMimeTypes)) {
                    throw new Exception(__('Video preview must be the type of MP4 or WEBM'));
                }
                if ($previewVideo->size > $category->max_preview_file_size) {
                    throw new Exception(__('Video preview max file size is') . ': ' . bytesToMegabytes($category->max_preview_file_size) . __('MB'));
                }
                $response['preview_type'] = 'video';
                $response['preview_video'] = $previewVideo->path;
            } else {
                if ($required) {
                    throw new Exception(__('Video preview Cannot be empty'));
                }
            }
        }

        if ($category->isFileTypeFileWithAudioPreview()) {
            if ($request->filled('preview_audio')) {
                $previewAudio = UploadedFile::where('user_id', $this->author->id)->where('id', $request->preview_audio)->notExpired()->first();
                if (!$previewAudio) {
                    throw new Exception(__('One or more of the selected files are expired or not exist'));
                }
                if (!in_array($previewAudio->mime_type, $this->audioMimeTypes)) {
                    throw new Exception(__('Audio preview must be the type of MP3, MPEG or WAV'));
                }
                if ($previewAudio->size > $category->max_preview_file_size) {
                    throw new Exception(__('Audio preview max file size is') . ': ' . bytesToMegabytes($category->max_preview_file_size) . __('MB'));
                }
                $response['preview_type'] = 'audio';
                $response['preview_audio'] = $previewAudio->path;
            } else {
                if ($required) {
                    throw new Exception(__('Audio preview Cannot be empty'));
                }
            }
        }

        if ($request->filled('main_file')) {
            $mainFile = UploadedFile::where('user_id', $this->author->id)->where('id', $request->main_file)->notExpired()->first();
            if (!$mainFile) {
                throw new Exception(__('One or more of the selected files are expired or not exist'));
            }
            $mainFileTypes = explode(',', $category->main_file_types);
            if (!in_array($mainFile->extension, $mainFileTypes)) {
                throw new Exception(__('Main files must be the type of') . ': ' . $category->main_file_types);
            }
            $response['main_file'] = $mainFile->path;
        } else {
            if ($required) {
                throw new Exception(__('Main file Cannot be empty'));
            }
        }

        if ($category->isFileTypeFileWithImagePreview()) {
            if ($request->filled('screenshots')) {
                if ($required && count($request->screenshots) < 0) {
                    throw new Exception(__('Screenshots Cannot be empty'));
                }
                $screenshots = [];
                foreach ($request->screenshots as $screenshot) {
                    $screenshot = UploadedFile::where('user_id', $this->author->id)->where('id', $screenshot)->notExpired()->first();
                    if (!$screenshot) {
                        throw new Exception(__('One or more of the selected files are expired or not exist'));
                    }
                    if (!in_array($screenshot->mime_type, $this->imageMimeTypes)) {
                        throw new Exception(__('Screenshots must be the type of JPG, JPEG or PNG'));
                    }
                    $screenshots[] = $screenshot->path;
                }
                if (count($screenshots) > $category->maximum_screenshots) {
                    throw new Exception(__('Maximum screenshots is') . ': ' . $category->maximum_screenshots);
                }
                $response['screenshots'] = $screenshots;
            }
        }

        return (object) $response;
    }
    private function handleMoveFiles($item): void {
        if (!$item) {
            return;
        }

        $filesToMove = [
            $item->thumbnail,
            $item->preview_image,
            $item->preview_audio,
            $item->preview_video,
        ];

        // Merge screenshots array if exists
        if (!empty($item->screenshots)) {
            $filesToMove = array_merge($filesToMove, $item->screenshots);
        }

        // Filter out null or empty values and move files
        foreach (array_filter($filesToMove) as $file) {
            $this->moveFile($file);
        }
    }

    private function moveFile(string $path): void {
        $destinationDir = public_path("{$this->public_dir_path}" . dirname($path));

        // Create the directory if it doesn't exist
        File::ensureDirectoryExists($destinationDir, 0777, true);

        $sourcePath = storage_path("app/public/{$path}");
        $destinationPath = "{$destinationDir}/" . basename($path);

        if (File::exists($sourcePath)) {
            File::move($sourcePath, $destinationPath);
        }
    }
    private function createProductHistory($user_id,$productId, $title, $message = null) {
        $itemHistory = new ProductHistory();
        $itemHistory->user_id = $user_id;
        $itemHistory->product_id = $productId;
        $itemHistory->title = $title;
        $itemHistory->body = $message;
        $itemHistory->save();
    }
    private function handleFileDeletionAfterInsert($request, $item = null) {
        if ($request->filled('thumbnail')) {
            if ($item) {
                $item->deleteThumbnail();
            }
            $this->deleteUploadedFile($request->thumbnail);
        }

        if ($request->filled('preview_image')) {
            if ($item) {
                $item->deletePreviewImage();
            }
            $this->deleteUploadedFile($request->preview_image);
        }

        if ($request->filled('preview_video')) {
            if ($item) {
                $item->deletePreviewVideo();
            }
            $this->deleteUploadedFile($request->preview_video);
        }

        if ($request->filled('preview_audio')) {
            if ($item) {
                $item->deletePreviewAudio();
            }
            $this->deleteUploadedFile($request->preview_audio);
        }

        if ($request->filled('main_file')) {
            if ($item) {
                $item->deleteMainFile();
            }

            $this->deleteUploadedFile($request->main_file);
        }

        if ($request->filled('screenshots')) {
            if ($item) {
                $item->deleteScreenshots();
            }
            foreach ($request->screenshots as $screenshot) {
                $this->deleteUploadedFile($screenshot);
            }
        }
    }
    private function deleteUploadedFile($fileId) {
        $this->author = $this->getAdminUser();

        $uploadedFile = UploadedFile::where('id', $fileId)->notExpired()->first();
        if ($uploadedFile) {
            $uploadedFile->delete();
        }
        Storage::deleteDirectory("chunks/{$this->author->id}");
    }
    private function getAdminUser() {
        return User::adminUser()->first() ?? User::firstOrCreate(
            ['is_admin' => true],
            [
                'name'              => 'Admin',
                'username'          => 'admin',
                'email'             => 'admin@gmail.com',
                'password'          => Hash::make(1234),
                'is_author'         => true,
                'kyc_verify'        => true,
                'email_verified_at' => now(),
                'phone'             => '+16102347718',
                'gender'            => 'male',
                'designation'       => 'PHP, HTML5, CSS3, jQuery',
                'agree_policy'      => true,
                'country_id'        => 1,
                'state_id'          => 1,
                'city_id'           => 1,
                'address'           => 'Uttora 07, Dhaka-1230, DNCC, Bangladesh.',
                'about_me'          => "<p>Hello, I’m John Doe.</p>
                <p>UI, UX, Frontend Development, Backend Development and much more...</p>
                <p>PHP, HTML5, CSS3, jQuery, Web Design, UI - UX Design.</p>
                <p>I have been working as a freelancer for more than 10 years. And I have experience at this level as well. If you have special requests, you can contact me by e-mail. I can do what you want in a short time and deliver it in a very clean way.</p>
                <p>Mail: Demoemail@mail.com</p>
                <p>You can contact me faster on Instagram. If you follow and send a message, I will respond to messages within 30 minutes. If you don't follow me, I won't see the message because it goes to your other folder.</p>
                <p>Contact me on Instagram!</p>
                <p>Thank you.</p>",
                'my_skill'          => "<p>This is one of the best WordPress Theme. It is clean, user friendly, fully responsive, pixel perfect, modern design with latest WordPress Technologies</p>
                <p>Fully Responsive Bootstrap Based (3.x) Latest</p>
                <ul>
                    <li>Clean, Modern & Beautiful Design</li>
                    <li>4 Unique Header Style</li>
                    <li>Elementor Page Builder</li>
                    <li>4 Footer Copyright Style</li>
                    <li>100% Valid Code</li>
                    <li>3000+ Font Icon</li>
                    <li>One Click Demo Import</li>
                    <li>Powerful Options Panel</li>
                </ul>",
                'facebook'          => 'https://facebook.com/',
                'pinterest'         => 'https://pinterest.com/',
                'dribbble'          => 'https://dribbble.com/',
                'twitter'           => 'https://twitter.com/',
                'linkedIn'          => 'https://linkedin.com/in/',
            ]
        );
    }

    public function statusUpdate(Request $request, $slug) {
        checkAdminHasPermissionAndThrowException('product.update');
        $item = Product::whereSlug($slug)->firstOrFail();
        $request->validate([
            'status' => ['required', 'integer', 'min:1', 'max:6'],
        ], [
            'status.required' => __('Status is required.'),
            'status.integer'  => __('Status must be a valid number.'),
            'status.min'      => __('Invalid status value.'),
            'status.max'      => __('Invalid status value.'),
        ]);

        $item->status = $request->status;
        if (is_subscription() && !$item->was_approved && $request->status == 4) {
            $item->was_approved = true;
            $item->author->plan_usage_tracker->increment('used_upload_count', 1);
        }
        $item->update();

        $item?->histories()->update(['status' => 0]);

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }
    public function toggleProductField($slug,$column) {
        checkAdminHasPermissionAndThrowException('product.update');

        $item = Product::whereSlug($slug)->first();
        $status = $item->$column == 1 ? 0 : 1;
        $item->update([$column => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }
    public function download($slug) {
        try {
            $product = Product::whereSlug($slug)->firstOrFail();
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

}
