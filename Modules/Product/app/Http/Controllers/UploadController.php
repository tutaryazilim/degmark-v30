<?php

namespace Modules\Product\app\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Modules\Product\app\Models\UploadedFile;
use Modules\Product\app\Models\ProductCategory;
use Modules\Product\app\Http\Requests\UploadFileRequest;

class UploadController extends Controller {
    private $author;

    private $setting;

    public function __construct() {
        $this->author = User::adminUser()->first();
        $this->setting = cache()->get('setting');
    }
    public function upload(UploadFileRequest $request) {
        $category = ProductCategory::whereSlug($request->query('category'))->firstOrFail();
    
        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        $allowedExtensions = array_merge(explode(',', $category->main_file_types), ['jpeg', 'jpg', 'png', 'mp4', 'webm', 'mp3', 'mpeg', 'wav']);
    
        if (!in_array($extension, $allowedExtensions)) {
            return response()->json(['success' => false, 'message' => __('Invalid file type')], 422);
        }
    
        $originalFileName = preg_replace('/[^A-Za-z0-9.\-_]/', '_', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $originalFileName .= '_' . uniqid() . '.' . $extension;
    
        if (preg_match('/\{\{[^}]*\}\}|{!![^}]*!!}|<\?php|\{\}|\{[^}]*\}/', $originalFileName)) {
            return response()->json(['success' => false, 'message' => __('Invalid filename detected')], 400);
        }

        if (UploadedFile::where('user_id', $this->author->id)
            ->where('product_category_id', $category->id)
            ->where('name', $originalFileName)
            ->exists()) {
            return response()->json(['success' => false, 'message' => __('Duplicate file upload is not allowed')]);
        }

        $tempDir = "chunks/{$this->author->id}/{$request->dzuuid}";
        Storage::makeDirectory($tempDir);

        $chunkPath = "{$tempDir}/{$request->dzchunkindex}";
        Storage::put($chunkPath, file_get_contents($file->getRealPath()));

        if (count(Storage::files($tempDir)) === (int) $request->dztotalchunkcount) {
            $finalDir = "public/products/{$this->author->id}";
            Storage::makeDirectory($finalDir);
            $finalPath = "{$finalDir}/{$originalFileName}";

            $outputFile = Storage::path($finalPath);
            $handle = fopen($outputFile, 'wb');

            for ($i = 0; $i < $request->dztotalchunkcount; $i++) {
                $chunkFile = Storage::path("{$tempDir}/{$i}");
                if (!file_exists($chunkFile)) {
                    fclose($handle);
                    return response()->json(['success' => false, 'message' => __('Chunk missing')], 500);
                }
                fwrite($handle, file_get_contents($chunkFile));
            }
            fclose($handle);

            Storage::deleteDirectory($tempDir);

            $upload_file = UploadedFile::create([
                'user_id'             => $this->author->id,
                'product_category_id' => $category->id,
                'name'                => $originalFileName,
                'mime_type'           => $request->input('originalMimeType', $file->getClientMimeType()),
                'extension'           => $extension,
                'size'                => $request->dztotalfilesize,
                'path'                => "products/{$this->author->id}/{$originalFileName}",
                'expiry_at'           => Carbon::now($this->setting->timezone)->addHours($this->setting->upload_temp_file_duration ?? 24),
            ]);

            return response()->json([
                'success'   => true,
                'message'   => __('Upload completed: ') . $originalFileName,
                'id'        => $upload_file->id,
                'name'      => $upload_file->name,
                'mime_type' => $upload_file->mime_type,
                'extension' => $upload_file->extension,
                'size'      => $upload_file->size,
            ]);
        }

        return response()->json(['success' => true, 'message' => __('Chunk uploaded successfully')]);
    }

    public function deleteUploadFile(Request $request, $id) {
        $query = $request->query('category');
        $category = ProductCategory::whereSlug($query)->first();
        $uploadFile = UploadedFile::where(['product_category_id' => $category->id, 'user_id' => $this->author->id, 'id' => $id])->first();
        if ($category && $uploadFile) {
            $path = "app/public/{$uploadFile->path}";
            if (File::exists(storage_path($path))) {
                File::delete(storage_path($path));
            }
            $uploadFile->delete();
            return response()->json(['success' => true, 'message' => __('Deleted Successfully')]);
        }
        return response()->json(['success' => false, 'message' => __('Not Found!')]);

    }
}
