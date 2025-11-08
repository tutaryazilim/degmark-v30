@extends('admin.master_layout')
@section('title')
    <title>{{ __('Ads') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Ads') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Ads') => '#',
            ]" />
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Ads')" />
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.ads-section.update') }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group">
                                            <x-admin.form-switch name="ads_status" label="{{ __('Status') }}"
                                                :checked="$setting?->ads_status == 1" />
                                        </div>
                                        <div class="form-group ads-image-box @if ($setting?->ads_status == 0) d-none @endif">
                                            <x-admin.form-input id="ads_link"  name="ads_link" label="{{ __('Link') }}" placeholder="{{ __('Enter Link') }}" value="{{ $setting?->ads_link }}" required="true"/>
                                        </div>
                                        <div class="form-group ads-image-box @if ($setting?->ads_status == 0) d-none @endif">
                                            <x-admin.form-image-preview :image="$setting?->ads_image" name="ads_image" label="{{ __('Existing Ads Image') }}" required="0" />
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
        "use strict";
        $(document).ready(function() {
            $('input[name="ads_status"]').change(function() {
                $('.ads-image-box').toggleClass('d-none');
            });
        });
    </script>
@endpush
