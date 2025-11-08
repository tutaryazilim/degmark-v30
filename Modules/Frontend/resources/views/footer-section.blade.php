@extends('admin.master_layout')
@section('title')
    <title>{{ __('Footer') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Footer') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Footer') => '#',
            ]" />
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Footer')" />
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.footer-section.update') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group">
                                            <x-admin.form-image-preview :image="$setting?->footer_payment_image" name="footer_payment_image"
                                                label="{{ __('Existing Payment Card Image') }}" required="0" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-textarea id="copyright_text" name="copyright_text"
                                                label="{{ __('Copyright Text') }}"
                                                placeholder="{{ __('Enter Copyright Text') }}"
                                                value="{{ $setting->copyright_text }}" maxlength="1000" required="true" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-input id="footer_community_link" name="footer_community_link"
                                                label="{{ __('Community link') }}"
                                                placeholder="{{ __('Enter Community link') }}"
                                                value="{{ $setting?->footer_community_link }}" required="true" />
                                        </div>
                                        <div class="col-md-12">
                                            <x-admin.update-button :text="__('Update')" />
                                        </div>
                                    </div>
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
    </script>
@endpush
