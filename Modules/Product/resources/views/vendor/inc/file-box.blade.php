<div class="dropzone" id="myDropzone">
    <div class="dz-message">
        <div class="upload_form_input">
            <div class="upload_box">
                <div class="img">
                    <img src="{{ asset('frontend/images/upload_2.png') }}" alt="{{ __('Upload') }}" class="img-fluid w-100">
                </div>
                <label>{{ __('Drop files here to upload') }} </label>
                <small
                    class="text-muted">{{ __('Drag or click to upload. Allowed: ZIP, RAR, JPEG, JPG, PNG, MP3, MPEG, WAV, MP4, WEBM.') }} {{__('Max size')}}: {{ bytesToMegabytes($setting?->max_upload_file_size) }} {{ __('MB') }}. {{__('Max')}} {{ $setting?->max_upload_files }} {{__('files')}}</small>
            </div>
        </div>
    </div>
</div>
<ul class="list-group mt-4" id="fileList">
    @foreach ($uploadFiles as $upload_file)
        <li id="upload-file-{{ $upload_file->id }}"
            class="list-group-item file-list-item d-flex align-items-center justify-content-between">
            <div class="w-100">
                <div class="d-flex align-items-center">
                    <i class="fas fs-3 me-3 text-primary file-icon" data-mime="{{ $upload_file->mime_type }}"></i>
                    <span>{{ $upload_file->name }} <span class="file-size">({{ bytesToMegabytes($upload_file->size) }}
                            {{ __('MB') }})</span></span>
                </div>
                <div class="progress me-3" style="width:100%; height: 5px;">
                    <div class="progress-bar progress-bar-striped bg-success" role="progressbar" style="width: 100%;">
                    </div>
                </div>
            </div>
            <button type="button" class="btn btn-danger btn-sm justify-content-end ms-3"
                onclick="deleteFile('{{ $upload_file->id }}')">
                <i class="fas fa-trash"></i>
            </button>
        </li>
    @endforeach
</ul>
@php
    $is_required_field = isRoute(['vendor.products.create']);
@endphp
<div class="col-12">
    <div class="upload_form_input">
       <label for="thumbnail">{{ __('Thumbnail') }}{{$is_required_field ? '*':''}}</label>
    <select class="form-select select2" id="thumbnail" name="thumbnail">
        <option value="">--</option>
        @foreach ($uploadFiles as $upload_file)
            @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('thumbnail'))>{{ $upload_file->name }}
                    ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                </option>
            @endif
        @endforeach
    </select>
    <small>{{ __('Thumbnail size') }}:
        {{ $category->thumbnail_width }}X{{ $category->thumbnail_height }}
        ({{ __('JPG, JPEG or PNG format') }})</small>                             
    </div>
</div>
@if ($category->isFileTypeFileWithImagePreview())
    <div class="col-12">
        <div class="upload_form_input">
          <label for="preview_image">{{ __('Preview Image') }}{{$is_required_field ? '*':''}}</label>
        <select class="form-select select2" id="preview_image" name="preview_image">
            <option value="">--</option>
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                    <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('preview_image'))>{{ $upload_file->name }}
                        ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                    </option>
                @endif
            @endforeach
        </select>
        <small>{{ __('Preview Image size') }}:
            {{ $category->preview_image_width }}X{{ $category->preview_image_height }}
            ({{ __('JPG, JPEG or PNG format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>                          
        </div>
        
    </div>

    <div class="col-12">
        <div class="upload_form_input">
           <label for="screenshots">{{ __('Screenshots') }}{{$is_required_field ? '*':''}}</label>
        <select class="form-select select2" id="screenshots" name="screenshots[]" multiple>
            <option value="">--</option>
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                    <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('screenshots'))>{{ $upload_file->name }}
                        ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                    </option>
                @endif
            @endforeach
        </select>
        <small>{{ __('Product screenshots must be in') }}
            ({{ __('JPG, JPEG or PNG format') }}) {{ __('and') }}
            {{ __('maximum upload limit.') }}:
            ({{ $category->maximum_screenshots }}) </small>                         
        </div>
        
    </div>
@elseif($category->isFileTypeFileWithAudioPreview())
    <div class="col-12">
        <div class="upload_form_input">
           <label for="preview_audio">{{ __('Audio Preview') }}{{$is_required_field ? '*':''}}</label>
        <select class="form-select select2" id="preview_audio" name="preview_audio">
            <option value="">--</option>
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['mp3', 'mpeg', 'wav']))
                    <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('preview_audio'))>{{ $upload_file->name }}
                        ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                    </option>
                @endif
            @endforeach
        </select>
        <small>{{ __('Audio supports') }}:
            ({{ __('MP3,MPEG or WAV format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>                         
        </div>
        
    </div>
@else
    <div class="col-12">
        <div class="upload_form_input">
            <label for="preview_image">{{ __('Preview Image') }}{{$is_required_field ? '*':''}}</label>
        <select class="form-select select2" id="preview_image" name="preview_image">
            <option value="">--</option>
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                    <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('preview_image'))>{{ $upload_file->name }}
                        ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                    </option>
                @endif
            @endforeach
        </select>
        <small>{{ __('Preview Image size') }}:
            {{ $category->preview_image_width }}X{{ $category->preview_image_height }}
            ({{ __('JPG, JPEG or PNG format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>                        
        </div>
        
    </div>

    <div class="col-12">
        <div class="upload_form_input">
             <label for="preview_video">{{ __('Video Preview') }}{{$is_required_field ? '*':''}}</label>
        <select class="form-select select2" id="preview_video" name="preview_video">
            <option value="">--</option>
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['mp4', 'webm']))
                    <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('preview_video'))>{{ $upload_file->name }}
                        ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                    </option>
                @endif
            @endforeach
        </select>
        <small>{{ __('Video supports') }}:
            {{ $category->preview_image_width }}X{{ $category->preview_image_height }}
            ({{ __('MP4 or WEBM format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>                       
        </div>
        
    </div>
@endif
<div class="col-12">
    <div class="upload_form_input">
       <label for="main_file">{{ __('Main File') }}{{$is_required_field ? '*':''}}</label>
    <select class="form-select select2" id="main_file" name="main_file">
        <option value="">--</option>
        @foreach ($uploadFiles as $upload_file)
            @if (in_array($upload_file->extension, explode(',', $category->main_file_types)))
                <option value="{{ $upload_file->id }}" @selected($upload_file->id == old('main_file'))>{{ $upload_file->name }}
                    ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})
                </option>
            @endif
        @endforeach
    </select>
    <small>{{ __('Files Available for Download by Buyers') }}:
        ({{ $category->main_file_types }}) </small>                             
    </div>
    
</div>

@push('frontend_js')
    <script>
        var base_url = "{{ url('/seller') }}";
        var categorySlug = "{{ $category->slug }}";
        var maxFiles = Number("{{ $setting?->max_upload_files }}");
        var uploadsFiles = Number("{{ count($uploadFiles) }}");
        var uploadsLimitMessage = `{{ __('Upload limit reached. You can upload up to') }} ${maxFiles} {{ __('files') }}`;
        var maxUploadSize = "{{ $setting?->max_upload_file_size }}";
        var maxFilesize = Number("{{ bytesToMegabytes($setting?->max_upload_file_size) }}");
        var chunkSize = Math.min("{{ serverMaxUploadSize() }}", 2 * 1024 * 1024);
        var dictDefaultMessage = "{{ __('Drop files here to upload') }}";
        var failedMessage = "{{ __('Upload failed') }}";
        var maxFileSizeMessage = "{{ __('File is too big. Max filesize') }}" + `: ${maxFilesize} MB`;
        var globalErrorMessage = "{{ __('Something went wrong, please try again') }}";
        var mainFileTypes = "{{ $category->main_file_types }}";
        var maxScreenshots = "{{ __('Product screenshots maximum') }}";
        var maxScreenshotsMessage = `{{ __('You can only select up to') }} ${maxScreenshots} {{ __('screenshots') }}`;
    </script>
    <script src="{{ asset('global/js/dropzone.min.js') }}"></script>
    <script src="{{ asset('global/js/upload.js') }}"></script>
@endpush
