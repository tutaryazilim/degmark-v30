@extends('admin.master_layout')
@section('title')
    <title>{{ __('Why Choose Us') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Why Choose Us') . ' (' . $theme_info->title . ')' }}"
                :list="[
                    __('Dashboard') => route('admin.dashboard'),
                    __('Why Choose Us') => '#',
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
                                                href="{{ route('admin.why-choose-us-section.index', ['code' => $language->code]) }}"><i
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
                                <x-admin.form-title :text="__('Why Choose Us')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.dashboard')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.why-choose-us-section.update', ['code' => $code]) }}"
                                    method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :label="__('Background Image')" div_id="background-image-preview"
                                                label_id="background-image-label" input_id="background-image-upload" name="background_image"
                                                :image="$sectionData?->global_content?->background_image" required="0" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-input id="title_one" data-translate="true" name="title_one"
                                                label="{{ __('Title One') }}" placeholder="{{ __('Enter Title One') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->title_one }}"
                                                required="true" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-input id="title_two" data-translate="true" name="title_two"
                                                label="{{ __('Title Two') }}" placeholder="{{ __('Enter Title Two') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->title_two }}"
                                                required="true" />
                                        </div>

                                        <div class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :label="__('Item one image')" div_id="image-preview-one"
                                                label_id="image-label-one" input_id="image-upload-one" name="item_image_one"
                                                :image="$sectionData?->global_content?->item_image_one" required="0" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-input id="item_one_title" data-translate="true" name="item_one_title"
                                                label="{{ __('Item One Title') }}" placeholder="{{ __('Enter Item One Title') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->item_one_title }}"
                                                required="true" />
                                        </div>
                                        <div class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :label="__('Item two image')" div_id="image-preview-two"
                                                label_id="image-label-two" input_id="image-upload-two" name="item_image_two"
                                                :image="$sectionData?->global_content?->item_image_two" required="0" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-input id="item_two_title" data-translate="true" name="item_two_title"
                                                label="{{ __('Item Two Title') }}" placeholder="{{ __('Enter Item Two Title') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->item_two_title }}"
                                                required="true" />
                                        </div>
                                        <div class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :label="__('Item three image')" div_id="image-preview-three"
                                                label_id="image-label-three" input_id="image-upload-three" name="item_image_three"
                                                :image="$sectionData?->global_content?->item_image_three" required="0" />
                                        </div>
                                        <div class="form-group">
                                            <x-admin.form-input id="item_three_title" data-translate="true" name="item_three_title"
                                                label="{{ __('Item Three Title') }}"
                                                placeholder="{{ __('Enter Item Three Title') }}"
                                                value="{{ $sectionData?->getTranslation($code)?->content?->item_three_title }}"
                                                required="true" />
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

                $.uploadPreview({
                    input_field: "#image-upload-two",
                    preview_box: "#image-preview-two",
                    label_field: "#image-label-two",
                    label_default: "{{ __('Choose Icon') }}",
                    label_selected: "{{ __('Change Icon') }}",
                    no_label: false,
                    success_callback: null
                });

                $.uploadPreview({
                    input_field: "#image-upload-three",
                    preview_box: "#image-preview-three",
                    label_field: "#image-label-three",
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
