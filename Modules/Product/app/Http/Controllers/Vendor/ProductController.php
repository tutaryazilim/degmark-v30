<?php

namespace Modules\Product\app\Http\Controllers\Vendor;

use App\Enums\OrderStatus;
use App\Enums\RedirectType;
use App\Http\Controllers\Controller;
use App\Traits\GlobalMailTrait;
use App\Traits\RedirectHelperTrait;
use Carbon\Carbon;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Modules\GlobalSetting\app\Models\CustomPagination;
use Modules\Product\app\Http\Requests\ProductRequest;
use Modules\Product\app\Models\Product;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Models\ProductHistory;
use Modules\Product\app\Models\ProductSubCategory;
use Modules\Product\app\Models\ProductUpdate;
use Modules\Product\app\Models\UploadedFile;

class ProductController extends Controller {
    use RedirectHelperTrait, GlobalMailTrait;
    private $imageMimeTypes = ['image/png', 'image/jpg', 'image/jpeg'];

    private $videoMimeTypes = ['video/mp4', 'video/webm'];

    private $audioMimeTypes = ['audio/mpeg', 'audio/wav'];

    private $setting;
    private $public_dir_path;

    public function __construct() {
        $this->setting = cache()->get('setting');
        $this->public_dir_path = Product::PUBLIC_DIR;
        $this->middleware(function (Request $request, Closure $next) {
            if (userAuth()->is_author == true) {
                return $next($request);
            }
            abort(404);
        });
    }
    public function index(Request $request) {
        $query = Product::query();
        $user = userAuth();
        $query->select('id', 'user_id', 'product_category_id', 'product_sub_category_id', 'title', 'slug', 'thumbnail', 'preview_type', 'preview_image', 'preview_audio', 'preview_video', 'demo_link', 'regular_price', 'extended_price', 'status')->with(['category:id,slug,name,fee_type,regular_buyer_fee', 'subCategory:id,slug,name', 'author:id,name'])->where('user_id', $user->id)->whereNotIn('status', [Product::STATUS_HARD_REJECTED, Product::STATUS_DELETED])->withAvg(['reviews' => function ($query) {
            $query->where('status', 1);
        }], 'rating')
            ->withCount(['reviews' => function ($query) {
                $query->where('status', 1);
            }])->withCount(['order_items' => function ($query) {
            $query->whereRelation('order', 'payment_status', OrderStatus::COMPLETED);
        }]);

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

        $per_age = cache('CustomPagination')?->product_list ?? CustomPagination::where('section_name', 'Product List')->value('item_qty');

        $products = $query->paginate($per_age);

        return view('product::vendor.index', compact('user', 'products'));
    }

    public function create(Request $request) {
        $user = userAuth();
        if ($redirect = is_not_upload_product($user)) {
            return $redirect;
        }

        $query = $request->query('category');
        $category = ProductCategory::with(['subCategories' => function ($q) {
            $q->active()->select('id', 'product_category_id', 'name', 'slug');
        }, 'categoryOptions' => function ($q) {
            $q->active()->select('id', 'product_category_id', 'name', 'type', 'options', 'is_required');
        }])->whereSlug($query)->first();
        if (!$category) {
            return redirect()->back()->with(['error-type' => 'error', 'message' => __('Category Not Found')]);
        }

        $uploadFiles = UploadedFile::where('user_id', $user->id)->where('product_category_id', $category->id)->get();

        return view('product::vendor.create', compact('category', 'uploadFiles'));
    }

    public function store(ProductRequest $request) {
        try {
            $user = userAuth();
            if ($redirect = is_not_upload_product($user)) {
                return $redirect;
            }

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

            $status = $this->setting->adding_require_review ? Product::STATUS_PENDING : Product::STATUS_APPROVED;
            $itemHistoryTitle = $this->setting->adding_require_review ? ProductHistory::TITLE_SUBMISSION : ProductHistory::TITLE_TRUST_SUBMISSION;

            DB::beginTransaction();

            $item = new Product();
            $item->user_id = $user->id;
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
            $item->status = $status;
            $item->save();

            $this->createProductHistory($item->id, $itemHistoryTitle, $request->message);
            $this->handleFileDeletionAfterInsert($request);

            DB::commit();

            $this->handleMoveFiles($item);

            if ($this->setting->adding_require_review) {
                try {
                    $str_replace = [
                        'author'       => $user->name,
                        'product_name' => $item->title,
                        'review_link'  => $item->getReviewsLink(),
                    ];
                    [$subject, $message] = $this->fetchEmailTemplate('new_product_submission', $str_replace);
                    $this->sendMail($this->setting->contact_message_receiver_mail, $subject, $message);
                } catch (Exception $e) {
                    info($e->getMessage());
                }

                return to_route('vendor.products.index')->with(['alert-type' => 'success', 'message' => __('Your item has been submitted successfully, we will review it as soon as possible.')]);
            } else {
                if (is_subscription()) {
                    $item->was_approved = true;
                    $item->save();
                    $user->plan_usage_tracker->increment('used_upload_count', 1);
                }
                try {
                    $str_replace = [
                        'author'       => $user->name,
                        'product_name' => $item->title,
                        'product_link' => $item->getLink(),
                    ];
                    [$subject, $message] = $this->fetchEmailTemplate('product_approved', $str_replace);
                    $this->sendMail($user->email, $subject, $message);
                } catch (Exception $e) {
                    info($e->getMessage());
                }
                return to_route('vendor.products.index')->with(['alert-type' => 'success', 'message' => __('Your item has been added successfully.')]);
            }

        } catch (Exception $e) {
            DB::rollback();
            info($e->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'vendor.products.index');
        }
    }
    public function edit($id) {
        $user_id = userAuth()->id;
        $product = Product::where('id', $id)->where('user_id', $user_id)
            ->whereIn('status', [Product::STATUS_SOFT_REJECTED, Product::STATUS_APPROVED, Product::STATUS_RESUBMITTED])->with([
            'category',
            'subCategory',
            'category.categoryOptions' => function ($q) {
                $q->active()->select('id', 'product_category_id', 'name', 'type', 'options', 'is_required');
            },
        ])->firstOrFail();

        $category = $product->category;

        $uploadFiles = UploadedFile::where('user_id', $user_id)->where('product_category_id', $product->category->id)->get();

        return view('product::vendor.edit', compact('product', 'category', 'uploadFiles'));
    }

    public function update(ProductRequest $request, $id) {
        try {
            $user = userAuth();
            $item = Product::where('id', $id)->where('user_id', $user->id)->with('admin_latest_review.admin:id,email,name')
                ->whereIn('status', [Product::STATUS_SOFT_REJECTED, Product::STATUS_APPROVED, Product::STATUS_RESUBMITTED])->firstOrFail();

            $category = $item->category->load('categoryOptions');

            $options = $this->handleItemOptions($request, $category);

            try {
                $itemFiles = $this->handleItemFiles($request, $category, false);
            } catch (Exception $e) {
                info($e->getMessage());
                return redirect()->back()->withInput()->with(['alert-type'=>'error','message'=>$e->getMessage()]);
            }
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

            $regularPrice = $request->regular_license_price;
            $extendedPrice = $request->extended_license_price;

            DB::beginTransaction();

            if ($this->setting->updating_require_review) {
                if (!$item->isApproved()) {
                    $slug = $request->slug;
                    $status = Product::STATUS_RESUBMITTED;
                    $itemHistoryTitle = ProductHistory::TITLE_RESUBMISSION;
                    $toastrMessage = __('Your item has been resubmitted successfully');
                } else {
                    if ($item->hasUpdate()) {
                        return redirect()->back()->with(['alert-type' => 'error', 'message' => __('You have a pending update please wait until we processed.')]);
                    }

                    $regularPrice = $regularPrice == $item->regular_price ? null : $regularPrice;
                    $extendedPrice = $extendedPrice == $item->extended_price ? null : $extendedPrice;

                    $product_update = ProductUpdate::create([
                        'product_id'              => $item->id,
                        'user_id'                 => $item->user_id,
                        'title'                   => $request->title,
                        'description'             => $request->description,
                        'product_category_id'     => $item->product_category_id,
                        'product_sub_category_id' => $item->product_sub_category_id,
                        'options'                 => $options,
                        'version'                 => $request->version,
                        'demo_link'               => $request->demo_link,
                        'tags'                    => $request->tags,
                        'preview_type'            => $item->preview_type,
                        'thumbnail'               => $thumbnail,
                        'preview_image'           => $previewImage,
                        'preview_audio'           => $previewAudio,
                        'preview_video'           => $previewVideo,
                        'main_file'               => $mainFile ?? null,
                        'screenshots'             => $screenshots,
                        'regular_price'           => $regularPrice,
                        'extended_price'          => $extendedPrice,
                    ]);

                    DB::commit();

                    $this->createProductHistory($item->id, ProductHistory::TITLE_UPDATE_SUBMISSION, $request->message);
                    $this->handleFileDeletionAfterInsert($request);
                    $this->handleMoveFiles($product_update);

                    return to_route('vendor.products.index')->with(['alert-type' => 'success', 'message' => __('Your update has been submitted successfully, we will review it as soon as possible.')]);
                }
            } else {
                $slug = $item->slug;
                $status = Product::STATUS_APPROVED;
                $itemHistoryTitle = ProductHistory::TITLE_TRUST_UPDATE;
                $toastrMessage = __('Your item has been updated successfully');
            }
            $updated = false;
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
                if ($status == Product::STATUS_APPROVED) {
                    $item->last_update_at = Carbon::now();
                    $updated = true;
                }
            }

            if ($screenshots) {
                $item->screenshots = $screenshots;
            }
            $item->regular_price = $regularPrice;
            $item->extended_price = $extendedPrice;
            $item->status = $status;

            if ($regularPrice != $item->regular_price || $extendedPrice != $item->extended_price) {
                $priceUpdatedAt = Carbon::now();
            } else {
                $priceUpdatedAt = $item->price_updated_at;
            }
            $item->price_updated_at = $priceUpdatedAt;
            $item->update();

            if ($updated) {
                try {
                    $str_replace = [
                        'author'       => $user->name,
                        'product_name' => $item->title,
                        'product_link' => $item->getLink(),
                    ];
                    [$subject, $message] = $this->fetchEmailTemplate('product_updated', $str_replace);
                    $this->sendMail($user->email, $subject, $message);
                } catch (Exception $e) {
                    info($e->getMessage());
                }
            }

            $this->createProductHistory($item->id, $itemHistoryTitle, $request->message);
            $this->handleFileDeletionAfterInsert($request, $itemClone);
            $this->handleMoveFiles($item);

            if (!$itemClone->isResubmitted()) {
                try {
                    $item?->admin_latest_review->update(['status' => 0]);
                    $str_replace = [
                        'author'       => $user->name,
                        'product_name' => $item->title,
                        'review_link'  => $item->getReviewsLink(),
                    ];
                    [$subject, $message] = $this->fetchEmailTemplate('product_resubmission', $str_replace);
                    $this->sendMail($item?->admin_latest_review?->admin?->email, $subject, $message);
                } catch (Exception $e) {
                    info($e->getMessage());
                }
            }

            DB::commit();

            return to_route('vendor.products.index')->with(['alert-type' => 'success', 'message' => $toastrMessage]);

        } catch (Exception $e) {
            DB::rollback();
            info($e->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'vendor.products.index');
        }
    }
    public function destroy($id) {
        try {
            $user = userAuth();
            $item = Product::where('id', $id)->where('user_id', $user->id)->whereNotIn('status', [Product::STATUS_HARD_REJECTED, Product::STATUS_DELETED])->firstOrFail();
            if ($item->isApproved()) {
                $item->softDelete();
            } else {
                $item->delete();
            }
            try {
                $str_replace = [
                    'author'          => $user->name,
                    'product_name'    => $item->title,
                    'deletion_reason' => __('You have deleted your product.'),
                ];
                [$subject, $message] = $this->fetchEmailTemplate('product_deleted', $str_replace);
                $this->sendMail($user->email, $subject, $message);
            } catch (Exception $e) {
                info($e->getMessage());
            }
            return $this->redirectWithMessage(RedirectType::DELETE->value, 'vendor.products.index');
        } catch (Exception $e) {
            info($e->getMessage());
            return $this->redirectWithMessage(RedirectType::ERROR->value, 'vendor.products.index');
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
        $user_id = userAuth()->id;

        if ($request->filled('thumbnail')) {
            $thumbnail = UploadedFile::where('user_id', $user_id)->where('id', $request->thumbnail)->notExpired()->first();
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
                $previewImage = UploadedFile::where('user_id', $user_id)->where('id', $request->preview_image)->notExpired()->first();
                if (!$previewImage) {
                    throw new Exception(__('One or more of the selected files are expired or not exist'));
                }
                if (!in_array($previewImage->mime_type, $this->imageMimeTypes)) {
                    throw new Exception(__('Preview image must be the type of JPG,JPEG or PNG'));
                }
                if ($previewImage->size > $category->max_preview_file_size) {
                    throw new Exception(__('Preview image max file size is') . ': ' . bytesToMegabytes($category->max_preview_file_size).' ' . __('MB'));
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
                $previewVideo = UploadedFile::where('user_id', $user_id)->where('id', $request->preview_video)->notExpired()->first();
                if (!$previewVideo) {
                    throw new Exception(__('One or more of the selected files are expired or not exist'));
                }
                if (!in_array($previewVideo->mime_type, $this->videoMimeTypes)) {
                    throw new Exception(__('Video preview must be the type of MP4 or WEBM'));
                }
                if ($previewVideo->size > $category->max_preview_file_size) {
                    throw new Exception(__('Video preview max file size is') . ': ' . bytesToMegabytes($category->max_preview_file_size).' ' . __('MB'));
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
                $previewAudio = UploadedFile::where('user_id', $user_id)->where('id', $request->preview_audio)->notExpired()->first();
                if (!$previewAudio) {
                    throw new Exception(__('One or more of the selected files are expired or not exist'));
                }
                if (!in_array($previewAudio->mime_type, $this->audioMimeTypes)) {
                    throw new Exception(__('Audio preview must be the type of MP3, MPEG or WAV'));
                }
                if ($previewAudio->size > $category->max_preview_file_size) {
                    throw new Exception(__('Audio preview max file size is') . ': ' . bytesToMegabytes($category->max_preview_file_size).' ' . __('MB'));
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
            $mainFile = UploadedFile::where('user_id', $user_id)->where('id', $request->main_file)->notExpired()->first();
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
                    $screenshot = UploadedFile::where('user_id', $user_id)->where('id', $screenshot)->notExpired()->first();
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
        $user_id = userAuth()->id;
        $uploadedFile = UploadedFile::where('id', $fileId)->notExpired()->first();
        if ($uploadedFile) {
            $uploadedFile->delete();
        }
        Storage::deleteDirectory("chunks/{$user_id}");
    }

    private function createProductHistory($productId, $title, $message = null) {
        $user_id = userAuth()->id;
        $itemHistory = new ProductHistory();
        $itemHistory->user_id = $user_id;
        $itemHistory->product_id = $productId;
        $itemHistory->title = $title;
        $itemHistory->body = $message;
        $itemHistory->save();
    }
}
