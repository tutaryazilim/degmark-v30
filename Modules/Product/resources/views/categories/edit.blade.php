@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Category') }}</title>
@endsection
@use('\Modules\Product\app\Models\ProductCategory')
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Edit Category') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Main Categories') => route('admin.categories.index'),
                __('Edit Category') => '#',
            ]" />
            <div class="section-body">
                <form action="{{ route('admin.categories.update', $category?->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <x-admin.form-title :text="__('Edit Category')" />
                            <div>
                                <x-admin.back-button :href="route('admin.categories.index')" />
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <x-admin.form-image-preview :image="$category?->image" required="0" />
                                </div>
                                <div
                                    class="form-group col-md-{{ $setting?->commission_type == 'subscription' ? '8' : '12' }}">
                                    <x-admin.form-input id="name" name="name" label="{{ __('Name') }}"
                                        value="{{ old('name', $category?->name) }}" required="true" />
                                </div>
                                @if ($setting?->commission_type == 'subscription')
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="fee_type">{{ __('Fee Type') }} <code>*</code></label>
                                            <x-admin.form-select id="fee_type" name="fee_type" class="select2">
                                                @foreach (ProductCategory::getFeeTypes() as $key => $value)
                                                    <option value="{{ $key }}" @selected(old('fee_type', $category?->fee_type) == $key)>
                                                        {{ $value }}
                                                    </option>
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="regular_buyer_fee">{{ __('Regular License Buyer fee') }}
                                                <code>*</code></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span
                                                        class="input-group-text fee-symbol">{{ old('fee_type', $category?->fee_type) == ProductCategory::FEE_TYPE_AMOUNT ? session('currency_icon', "$") : '%' }}</span>
                                                </div>
                                                <x-admin.form-input type="number" id="regular_buyer_fee"
                                                    name="regular_buyer_fee"
                                                    value="{{ old('regular_buyer_fee', $category?->regular_buyer_fee) }}" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-editor id="regular_content" name="regular_content"
                                                label="{{ __('Regular License Buyer fee Content') }}"
                                                value="{!! old('regular_content', $category?->regular_content) !!}" required="true" />
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="extended_buyer_fee">{{ __('Extended License Buyer fee') }}
                                                <code>*</code></label>
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span
                                                        class="input-group-text fee-symbol">{{ old('fee_type', $category?->fee_type) == ProductCategory::FEE_TYPE_AMOUNT ? session('currency_icon', "$") : '%' }}</span>
                                                </div>
                                                <x-admin.form-input type="number" id="extended_buyer_fee"
                                                    name="extended_buyer_fee"
                                                    value="{{ old('extended_buyer_fee', $category?->extended_buyer_fee) }}" />
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-editor id="extend_content" name="extend_content"
                                                label="{{ __('Extend License Buyer fee Content') }}"
                                                value="{!! old('extend_content', $category?->extend_content) !!}" required="true" />
                                        </div>

                                    </div>
                                @else
                                    <div class="form-group col-md-6">
                                        <x-admin.form-editor id="regular_content" name="regular_content"
                                            label="{{ __('Regular License Buyer fee Content') }}"
                                            value="{!! old('regular_content', $category?->regular_content) !!}" required="true" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <x-admin.form-editor id="extend_content" name="extend_content"
                                            label="{{ __('Extend License Buyer fee Content') }}"
                                            value="{!! old('extend_content', $category?->extend_content) !!}" required="true" />
                                    </div>
                                @endif

                                <input type="hidden" name="file_type" value="{{ $category?->file_type }}">
                                <div class="form-group col-md-4">
                                    <x-admin.form-select id="file_type" class="select2"
                                        label="{{ __('Preview File type') }}" required="true" disabled>
                                        @foreach (ProductCategory::getFileTypeOptions() as $key => $value)
                                            <option value="{{ $key }}" @selected(old('file_type', $category?->file_type) == $key)>
                                                {{ $value }}
                                            </option>
                                        @endforeach
                                    </x-admin.form-select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="thumbnail_width">{{ __('Thumbnail Width') }} <code>*</code></label>
                                    <div class="input-group">
                                        <x-admin.form-input type="number" id="thumbnail_width" name="thumbnail_width"
                                            value="{{ old('thumbnail_width', $category?->thumbnail_width) }}" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ __('PX') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="thumbnail_height">{{ __('Thumbnail Height') }} <code>*</code></label>
                                    <div class="input-group">
                                        <x-admin.form-input type="number" id="thumbnail_height" name="thumbnail_height"
                                            value="{{ old('thumbnail_height', $category?->thumbnail_height) }}" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ __('PX') }}</span>
                                        </div>
                                    </div>
                                </div>
                                @if (!$category?->isFileTypeFileWithAudioPreview())
                                    <div class="form-group col-md-4 preview_image_box">
                                        <label for="preview_image_width">{{ __('Preview Image Width') }} </label>
                                        <div class="input-group">
                                            <x-admin.form-input type="number" id="preview_image_width"
                                                name="preview_image_width"
                                                value="{{ old('preview_image_width', $category?->preview_image_width) }}" />
                                            <div class="input-group-append">
                                                <span class="input-group-text">{{ __('PX') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group col-md-4 preview_image_box">
                                        <label for="preview_image_height">{{ __('Preview Image Height') }}
                                            <code>*</code></label>
                                        <div class="input-group">
                                            <x-admin.form-input type="number" id="preview_image_height"
                                                name="preview_image_height"
                                                value="{{ old('preview_image_height', $category?->preview_image_height) }}" />
                                            <div class="input-group-append">
                                                <span class="input-group-text">{{ __('PX') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($category?->isFileTypeFileWithImagePreview())
                                    <div class="form-group col-md-4 maximum_screenshots_box">
                                        <x-admin.form-input type="number" id="maximum_screenshots"
                                            label="{{ __('Maximum Screenshots') }}" name="maximum_screenshots"
                                            value="{{ old('maximum_screenshots', $category?->maximum_screenshots) }}"
                                            required="true" />
                                        <small class="form-text">{{ __('A number ranging from 1 to 100.') }}</small>
                                    </div>
                                @endif
                                <div class="form-group col-md-4">
                                    <label for="max_preview_file_size">{{ __('Preview File (Size)') }}
                                        <code>*</code></label>
                                    <div class="input-group">
                                        <x-admin.form-input type="number" id="max_preview_file_size"
                                            name="max_preview_file_size"
                                            value="{{ old('max_preview_file_size', bytesToMegabytes($category?->max_preview_file_size)) }}" />
                                        <div class="input-group-append">
                                            <span class="input-group-text">{{ __('MB') }}</span>
                                        </div>
                                    </div>
                                    <small
                                        class="form-text d-block">{{ __('The file size of the preview image, video, or audio in megabytes.') }}</small>
                                </div>
                                <div class="form-group col-md-4">
                                    <x-admin.form-input id="main_file_types" name="main_file_types"
                                        label="{{ __('Main File Types') }}" value="{!! old('main_file_types', $category?->main_file_types) !!}"
                                        class="tags" required="true" />
                                    <small
                                        class="form-text d-block">{{ __('The permitted file formats for main uploads include ZIP, RAR, PDF, MP4, MP3, and others.') }}</small>
                                </div>
                                <div class="form-group col-md-4">
                                    <x-admin.form-input id="seo_title" name="seo_title" label="{{ __('SEO Title') }}"
                                        value="{{ old('seo_title', $category?->seo_title) }}" />
                                </div>
                                <div class="form-group">
                                    <x-admin.form-textarea id="seo_description" name="seo_description"
                                        label="{{ __('SEO Description') }}"
                                        value="{{ old('seo_description', $category?->seo_description) }}"
                                        maxlength="2000" />
                                </div>
                                <div class="form-group">
                                    <x-admin.form-switch name="status" label="{{ __('Status') }}" :checked="old('status', $category?->status) == 1" />
                                </div>
                                <div class="col-md-12">
                                    <x-admin.update-button :text="__('Update')" />
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
@push('css')
    <style>
        .form-group span.text-danger {
            display: none;
        }
    </style>
@endpush
@push('js')
    <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
    <script>
        $.uploadPreview({
            input_field: "#image-upload",
            preview_box: "#image-preview",
            label_field: "#image-label",
            label_default: "{{ __('Choose Image') }}",
            label_selected: "{{ __('Change Image') }}",
            no_label: false,
            success_callback: null
        });

        $(document).ready(function() {
            $(document).on('change', '#fee_type', function() {
                $('.fee-symbol').html($(this).val() == 2 ? '%' : session_currency);
            });
        });
    </script>
@endpush
