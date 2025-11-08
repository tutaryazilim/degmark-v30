@extends('admin.master_layout')
@section('title')
    <title>{{ __('Mobile App') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Mobile App') . ' (' . $theme_info->title . ')' }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Mobile App') => '#',
            ]" />
            <div class="section-body row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header gap-3 justify-content-between align-items-center">
                            <h5 class="m-0 service_card">{{ __('Available Translations') }}</h5>
                            @if ($code !== $languages->first()->code)
                                <x-admin.button id="translate-btn" :text="__('Translate')" />
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="lang_list_top">
                                <ul class="lang_list">
                                    @foreach ($languages as $language)
                                        <li><a id="{{ request('code') == $language->code ? 'selected-language' : '' }}"
                                                href="{{ route('admin.mobile-app-section.index', ['code' => $language->code]) }}"><i
                                                    class="fas {{ request('code') == $language->code ? 'fa-eye' : 'fa-edit' }}"></i>
                                                {{ $language->name }}</a></li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="mt-2 alert alert-danger" role="alert">
                                @php
                                    $current_language = $languages->where('code', request()->get('code'))->first();
                                @endphp
                                <p>{{ __('Your editing mode') }}:<b> {{ $current_language?->name }}</b></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Mobile App')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.dashboard')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.mobile-app-section.update', ['code' => $code]) }}"
                                    method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group col-md-6">
                                            <x-admin.form-input id="title_one" data-translate="true" name="title_one"
                                                label="{{ __('Title One') }}" placeholder="{{ __('Enter Title One') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->title_one }}"
                                                required="true" />
                                                <small class="text-danger">{{ __('wrap your word with [] for colorful title') }}</small>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <x-admin.form-input id="title_two" data-translate="true" name="title_two"
                                                label="{{ __('Title Two') }}" placeholder="{{ __('Enter Title Two') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->title_two }}"
                                                required="true" />
                                        </div>
                                        <div class="form-group col-12">
                                            <x-admin.form-textarea id="sub_title" name="sub_title"
                                                label="{{ __('Sub Title') }}"
                                                placeholder="{{ __('Enter Sub Title') }}" data-translate="true"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->sub_title }}"
                                                maxlength="255" required="true" />
                                        </div>
                                        <div class="form-group col-md-6 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-input id="play_store_link" name="play_store_link" label="{{ __('Play Store Link') }}"
                                                placeholder="{{ __('Enter Play Store Link') }}"
                                                value="{{ $setting?->play_store_link }}" />
                                        </div>
                                        <div class="form-group col-md-6 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-input id="app_store_link" name="app_store_link" label="{{ __('App Store Link') }}"
                                                placeholder="{{ __('Enter App Store Link') }}"
                                                value="{{ $setting?->app_store_link }}" />
                                        </div>
                                        <div
                                            class="form-group col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :label="__('Background Image')" div_id="background-image-preview"
                                                label_id="background-image-label" input_id="background-image-upload"
                                                name="background_image" :image="$sectionData?->global_content?->background_image" required="0" />
                                        </div>
                                        <div
                                            class="form-group col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :label="__('Foreground image')" div_id="image-preview-one"
                                                label_id="image-label-one" input_id="image-upload-one"
                                                name="foreground_image" :image="$sectionData?->global_content?->foreground_image" required="0" />
                                        </div>
                                    </div>
                                    <x-admin.save-button :text="__('Save')" />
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
    @if ($code == $languages->first()->code)
        <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                $.uploadPreview({
                    input_field: "#background-image-upload",
                    preview_box: "#background-image-preview",
                    label_field: "#background-image-label",
                    label_default: "{{ __('Choose Image') }}",
                    label_selected: "{{ __('Change Image') }}",
                    no_label: false,
                    success_callback: null
                });
                $.uploadPreview({
                    input_field: "#image-upload-one",
                    preview_box: "#image-preview-one",
                    label_field: "#image-label-one",
                    label_default: "{{ __('Choose Icon') }}",
                    label_selected: "{{ __('Change Icon') }}",
                    no_label: false,
                    success_callback: null
                });
            });
        </script>
    @endif
    <script>
        'use strict';
        $('#translate-btn').on('click', function() {
            translateAllTo("{{ $code }}");
        })
    </script>
@endpush
