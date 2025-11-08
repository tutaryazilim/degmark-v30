<?php

namespace Modules\Product\app\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadFileRequest extends FormRequest
{
    public function authorize(): bool {
        return true;
    }

    public function rules(): array {
        return [
            'file'              => 'required|file',
            'dzuuid'            => 'required|string',
            'dzchunkindex'      => 'required|integer',
            'dztotalchunkcount' => 'required|integer',
            'dztotalfilesize'   => 'required|numeric|max:' . ($this->getMaxFileSize()),
            'originalMimeType'  => 'required',
        ];
    }

    private function getMaxFileSize() {
        return optional(cache()->get('setting'))->max_upload_file_size ?? 0;
    }
    
    public function messages(): array {
        return [
            'file.required'              => __('The file is required.'),
            'file.file'                  => __('The uploaded file must be a valid file.'),
            
            'dzuuid.required'            => __('The file UUID is required.'),
            'dzuuid.string'              => __('The file UUID must be a valid string.'),
            
            'dzchunkindex.required'      => __('The chunk index is required.'),
            'dzchunkindex.integer'       => __('The chunk index must be an integer.'),
            
            'dztotalchunkcount.required' => __('The total chunk count is required.'),
            'dztotalchunkcount.integer'  => __('The total chunk count must be an integer.'),
            
            'dztotalfilesize.required'   => __('The total file size is required.'),
            'dztotalfilesize.numeric'    => __('The total file size must be a valid number.'),
            'dztotalfilesize.max'        => __('The file size must not exceed :max MB.'),
    
            'originalMimeType.required'  => __('The file MIME type is required.'),
            'originalMimeType.mimes'     => __('The file must be of a valid type: jpg, jpeg, png, mp3, mpeg, mp4, webm, zip, rar'),
        ];
    }

}
