@extends('admin.master_layout') @section('title')
    <title>{{ __('KYC Setting') }}</title>
    @endsection @section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('KYC Setting') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('KYC Setting') => '#',
            ]" />
            <div class="section-body">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('KYC Setting')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.dashboard')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.kyc.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <x-admin.form-image-preview :image="$setting?->kyc_front_image" name="kyc_front_image"
                                                label="{{ __('Existing Front Image') }}"
                                                button_label="{{ __('Update ID Front Image') }}" required="0" />
                                        </div>
                                        <div class="form-group col-md-3">
                                            <x-admin.form-image-preview div_id="image-preview-two" label_id="image-label-two"
                                                input_id="image-upload-two" :image="$setting?->kyc_back_image" name="kyc_back_image"
                                                label="{{ __('Existing Back Image') }}"
                                                button_label="{{ __('Update ID Back Image') }}" required="0" />
                                        </div>
                                        <div class="form-group col-md-3">
                                            <x-admin.form-image-preview div_id="image-preview-three" label_id="image-label-three"
                                                input_id="image-upload-three" :image="$setting?->kyc_passport_image" name="kyc_passport_image"
                                                label="{{ __('Existing Passport Image') }}"
                                                button_label="{{ __('Update Passport Image') }}" required="0" />
                                        </div>
                                        <div class="form-group col-md-3">
                                            <x-admin.form-image-preview div_id="image-preview-four" label_id="image-label-four"
                                                input_id="image-upload-four" :image="$setting?->kyc_selfie_image" name="kyc_selfie_image"
                                                label="{{ __('Existing Selfie Image') }}"
                                                button_label="{{ __('Update Selfie Image') }}" required="0" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-switch name="kyc_status" label="{{ __('Status') }}" :checked="$setting?->kyc_status == '1'" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-switch name="kyc_required" label="{{ __('Required') }}" :checked="$setting?->kyc_required == '1'" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-switch name="kyc_selfie_image_required" label="{{ __('Required Selfie') }}" :checked="$setting?->kyc_selfie_image_required == '1'" />
                                        </div>
                                    </div>

                                    <x-admin.update-button :text="__('Update')" />
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
    <script>
        $.uploadPreview({
            input_field: "#image-upload",
            preview_box: "#image-preview",
            label_field: "#image-label",
            label_default: "{{ __('Choose Image') }}",
            label_selected: "{{ __('Update Image') }}",
            no_label: false,
            success_callback: null
        });
        $.uploadPreview({
            input_field: "#image-upload-two",
            preview_box: "#image-preview-two",
            label_field: "#image-label-two",
            label_default: "{{ __('Choose Image') }}",
            label_selected: "{{ __('Update Image') }}",
            no_label: false,
            success_callback: null
        });
        $.uploadPreview({
            input_field: "#image-upload-three",
            preview_box: "#image-preview-three",
            label_field: "#image-label-three",
            label_default: "{{ __('Choose Image') }}",
            label_selected: "{{ __('Update Image') }}",
            no_label: false,
            success_callback: null
        });
        $.uploadPreview({
            input_field: "#image-upload-four",
            preview_box: "#image-preview-four",
            label_field: "#image-label-four",
            label_default: "{{ __('Choose Image') }}",
            label_selected: "{{ __('Update Image') }}",
            no_label: false,
            success_callback: null
        });
    </script>
@endpush
