<div class="tab-pane fade" id="product_tab" role="tabpanel">
    <form action="{{ route('admin.update-product-setting') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row">
            <div class="form-group col-md-6">
                <label for="minimum_price">{{ __('Minimum Price') }} <code>*</code></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">{{ session('currency_icon',"$") }}</span>
                    </div>
                    <x-admin.form-input type="number" name="minimum_price" id="minimum_price"
                        value="{{ old('minimum_price', $setting?->minimum_price) }}" />
                </div>
            </div>
            <div class="form-group col-md-6">
                <label for="maximum_price">{{ __('Maximum Price') }} <code>*</code></label>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">{{ session('currency_icon',"$") }}</span>
                    </div>
                    <x-admin.form-input type="number" name="maximum_price" id="maximum_price"
                        value="{{ old('maximum_price', $setting?->maximum_price) }}" />
                </div>
            </div>
            <div class="form-group col-md-6">
                <x-admin.form-input type="number" id="max_tags" label="{{ __('Max tags') }}"
                    name="max_tags" value="{{ old('max_tags', $setting?->max_tags) }}"
                    required="true" />
                <code
                    class="form-text d-block">{{ __('Specifies the maximum number of files an author can upload at once.') }}</code>
            </div>
            <div class="form-group col-md-6">
                <x-admin.form-input type="number" id="max_upload_files" label="{{ __('Maximum Upload Files') }}"
                    name="max_upload_files" value="{{ old('max_upload_files', $setting?->max_upload_files) }}"
                    required="true" />
                <code
                    class="form-text d-block">{{ __('Specifies the maximum number of files an author can upload at once.') }}</code>
            </div>
            <div class="form-group col-md-6">
                <label for="max_upload_file_size">{{ __('Max Upload File Size') }} <code>*</code></label>
                <div class="input-group">
                    <x-admin.form-input type="number" id="max_upload_file_size" name="max_upload_file_size"
                        value="{{ old('max_upload_file_size', bytesToMegabytes($setting?->max_upload_file_size)) }}" />
                    <div class="input-group-append">
                        <span class="input-group-text">{{ __('MB') }}</span>
                    </div>
                </div>
                <code
                    class="form-text d-block">{{ __('Defines the maximum allowed size for each uploaded file.') }}</code>
            </div>
            <div class="form-group col-md-6">
                <label for="max_upload_file_size">{{ __('Temp file duration') }} <code>*</code></label>
                <div class="input-group">
                    <x-admin.form-input type="number" id="upload_temp_file_duration" name="upload_temp_file_duration"
                        value="{{ old('upload_temp_file_duration', $setting?->upload_temp_file_duration) }}" />
                    <div class="input-group-append">
                        <span class="input-group-text">{{ __('Hours') }}</span>
                    </div>
                </div>
                <code
                    class="form-text d-block">{{ __('Uploaded files will be automatically removed after this duration if unused by the author.') }}</code>
            </div>
            <div class="form-group col-md-6">
                <x-admin.form-switch name="adding_require_review" label="{{ __('Adding Product require review') }}" :checked="$setting?->adding_require_review == '1'" />
            </div>
            <div class="form-group col-md-6">
                <x-admin.form-switch name="updating_require_review" label="{{ __('Updating Product require review') }}" :checked="$setting?->updating_require_review == '1'" />
            </div>
        </div>

        <x-admin.update-button :text="__('Update')" />

    </form>
</div>
