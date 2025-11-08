<div class="dropzone" id="myDropzone">
    <div class="dz-message d-flex flex-column">
            <div class="img">
                <img src="{{ asset('frontend/images/upload_2.png') }}" alt="{{ __('Upload') }}" width="60px" class="img-fluid h-auto">
            </div>
            <label>{{ __('Drop files here to upload') }} </label>
            <small
                    class="text-muted">{{ __('Drag or click to upload. Allowed: ZIP, RAR, JPEG, JPG, PNG, MP3, MPEG, WAV, MP4, WEBM.') }} {{__('Max size')}}: {{ bytesToMegabytes($setting?->max_upload_file_size) }} {{ __('MB') }}. {{__('Max')}} {{ $setting?->max_upload_files }} {{__('files')}}</small>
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
    $is_required_field = isRoute(['admin.products.create']);
@endphp
<div class="form-group">
    <x-admin.form-select name="thumbnail" id="thumbnail" class="select2" label="{{ __('Thumbnail') }}" required="{{$is_required_field}}">
        <x-admin.select-option value="" text="--" />
        @foreach ($uploadFiles as $upload_file)
            @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                <x-admin.select-option :selected="$upload_file->id == old('thumbnail')" value="{{ $upload_file->id }}"
                    text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})" />
            @endif
        @endforeach
    </x-admin.form-select>
    <small>{{ __('Thumbnail size') }}:
        {{ $category->thumbnail_width }}X{{ $category->thumbnail_height }}
        ({{ __('JPG, JPEG or PNG format') }})</small>
</div>
@if ($category->isFileTypeFileWithImagePreview())
    <div class="form-group">
        <x-admin.form-select name="preview_image" id="preview_image" class="select2" label="{{ __('Preview Image') }}"
            required="{{$is_required_field}}">
            <x-admin.select-option value="" text="--" />
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                    <x-admin.select-option :selected="$upload_file->id == old('preview_image')" value="{{ $upload_file->id }}"
                        text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})" />
                @endif
            @endforeach
        </x-admin.form-select>
        <small>{{ __('Preview Image size') }}:
            {{ $category->preview_image_width }}X{{ $category->preview_image_height }}
            ({{ __('JPG, JPEG or PNG format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>
    </div>
    <div class="form-group">
        <x-admin.form-select name="screenshots[]" id="screenshots" class="select2" label="{{ __('Screenshots') }}"
            required="{{$is_required_field}}" multiple="multiple">
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                    <x-admin.select-option :selected="$upload_file->id == old('screenshots')" value="{{ $upload_file->id }}"
                        text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }}
                                {{ __('MB') }})" />
                @endif
            @endforeach
        </x-admin.form-select>
        @error('screenshots')
            <span class="text-danger">{{ $message }}</span>
        @enderror
        <small>{{ __('Product screenshots must be in') }}
            ({{ __('JPG, JPEG or PNG format') }}) {{ __('and') }}
            {{ __('maximum upload limit.') }}:
            ({{ $category->maximum_screenshots }}) </small>
    </div>
@elseif($category->isFileTypeFileWithAudioPreview())
    <div class="form-group">
        <x-admin.form-select name="preview_audio" id="preview_audio" class="select2" label="{{ __('Audio Preview') }}" required="{{$is_required_field}}">
            <x-admin.select-option value="" text="--" />
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['mp3', 'mpeg', 'wav']))
                    <x-admin.select-option :selected="$upload_file->id == old('preview_audio')" value="{{ $upload_file->id }}"
                        text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})" />
                @endif
            @endforeach
        </x-admin.form-select>
        <small>{{ __('Audio supports') }}:
            ({{ __('MP3,MPEG or WAV format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>
    </div>
@else
    <div class="form-group">
        <x-admin.form-select name="preview_image" id="preview_image" class="select2" label="{{ __('Preview Image') }}"
            required="{{$is_required_field}}">
            <x-admin.select-option value="" text="--" />
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['jpg', 'jpeg', 'png']))
                    <x-admin.select-option :selected="$upload_file->id == old('preview_image')" value="{{ $upload_file->id }}"
                        text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})" />
                @endif
            @endforeach
        </x-admin.form-select>
        <small>{{ __('Preview Image size') }}:
            {{ $category->preview_image_width }}X{{ $category->preview_image_height }}
            ({{ __('JPG, JPEG or PNG format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>
    </div>
    <div class="form-group">
        <x-admin.form-select name="preview_video" id="preview_video" class="select2" label="{{ __('Video Preview') }}"
            required="{{$is_required_field}}">
            <x-admin.select-option value="" text="--" />
            @foreach ($uploadFiles as $upload_file)
                @if (in_array($upload_file->extension, ['mp4', 'webm']))
                    <x-admin.select-option :selected="$upload_file->id == old('preview_video')" value="{{ $upload_file->id }}"
                        text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }} {{ __('MB') }})" />
                @endif
            @endforeach
        </x-admin.form-select>
        <small>{{ __('Video supports') }}:
            {{ $category->preview_image_width }}X{{ $category->preview_image_height }}
            ({{ __('MP4 or WEBM format') }}) {{ __('and') }}
            {{ __('max size.') }}:
            ({{ bytesToMegabytes($category->max_preview_file_size) }}
            {{ __('MB') }})</small>
    </div>
@endif
<div class="form-group">
    <x-admin.form-select name="main_file" id="main_file" class="select2" label="{{ __('Main File') }}" required="{{$is_required_field}}">
        <x-admin.select-option value="" text="--" />
        @foreach ($uploadFiles as $upload_file)
            @if (in_array($upload_file->extension, explode(',', $category->main_file_types)))
                <x-admin.select-option :selected="$upload_file->id == old('main_file')" value="{{ $upload_file->id }}"
                    text="{{ $upload_file->name }} ({{ bytesToMegabytes($upload_file->size) }}
                                {{ __('MB') }})" />
            @endif
        @endforeach
    </x-admin.form-select>
    <small>{{ __('Files Available for Download by Buyers') }}:
        ({{ $category->main_file_types }}) </small>
</div>

@push('js')
    <script>
        var base_url = "{{ url('/admin') }}";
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
@push('css')
    <style>.form-group > span.text-danger {display: block;}</style>
@endpush
