@extends('admin.master_layout')
@section('title')
    <title>{{ __('Counter') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Counter') . ' (' . $theme_info->title . ')' }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Counter') => '#',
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
                                                href="{{ route('admin.counter-section.index', ['code' => $language->code]) }}"><i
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
                                <x-admin.form-title :text="__('Counter')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.dashboard')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.counter-section.update', ['code' => $code]) }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <ul class="nav nav-tabs" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active show" id="item-one-tab" data-bs-toggle="tab"
                                                href="#item-one" role="tab" aria-controls="item-one"
                                                aria-selected="true">{{ __('Item One') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="item-two-tab" data-bs-toggle="tab" href="#item-two"
                                                role="tab" aria-controls="item-two"
                                                aria-selected="false">{{ __('Item Two') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="counter-tab" data-bs-toggle="tab" href="#counter"
                                                role="tab" aria-controls="counter"
                                                aria-selected="false">{{ __('Counter') }}</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="bg-image-tab" data-bs-toggle="tab" href="#bg-image"
                                                role="tab" aria-controls="bg-image"
                                                aria-selected="false">{{ __('Background Image') }}</a>
                                        </li>
                                    </ul>
                                    <div class="tab-content tab-bordered">
                                        <div class="tab-pane fade active show" id="item-one" role="tabpanel"
                                            aria-labelledby="item-one-tab">
                                            <div class="row">
                                                <div
                                                    class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-image-preview :label="__('Item one image')" div_id="image-preview-one"
                                                        label_id="image-label-one" input_id="image-upload-one"
                                                        name="item_image_one" :image="$sectionData?->global_content?->item_image_one" required="0" />
                                                </div>
                                                <div class="form-group">
                                                    <x-admin.form-input id="item_one_title" data-translate="true"
                                                        name="item_one_title" label="{{ __('Item One Title') }}"
                                                        placeholder="{{ __('Enter Item One Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->item_one_title }}"
                                                        required="true" />
                                                </div>
                                                <div class="form-group">
                                                    <x-admin.form-textarea id="item_one_sub_title" name="item_one_sub_title"
                                                        label="{{ __('Item One Sub Title') }}"
                                                        placeholder="{{ __('Enter Item One Sub Title') }}"
                                                        data-translate="true"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->item_one_sub_title }}"
                                                        maxlength="255" required="true" />
                                                </div>
                                                <div
                                                    class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-input id="item_one_link" name="item_one_link"
                                                        label="{{ __('Item One Link') }}"
                                                        placeholder="{{ __('Enter Item One Link') }}"
                                                        value="{{ $sectionData?->global_content?->item_one_link }}"
                                                        required="true" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="item-two" role="tabpanel"
                                            aria-labelledby="item-two-tab">
                                            <div class="row">
                                                <div
                                                    class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-image-preview :label="__('Item two image')"
                                                        div_id="image-preview-two" label_id="image-label-two"
                                                        input_id="image-upload-two" name="item_image_two"
                                                        :image="$sectionData?->global_content?->item_image_two" required="0" />
                                                </div>
                                                <div class="form-group">
                                                    <x-admin.form-input id="item_two_title" data-translate="true"
                                                        name="item_two_title" label="{{ __('Item Two Title') }}"
                                                        placeholder="{{ __('Enter Item Two Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->item_two_title }}"
                                                        required="true" />
                                                </div>
                                                <div class="form-group">
                                                    <x-admin.form-textarea id="item_two_sub_title"
                                                        name="item_two_sub_title" label="{{ __('Item Two Sub Title') }}"
                                                        placeholder="{{ __('Enter Item Two Sub Title') }}"
                                                        data-translate="true"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->item_two_sub_title }}"
                                                        maxlength="255" required="true" />
                                                </div>
                                                <div
                                                    class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-input id="item_two_link" name="item_two_link"
                                                        label="{{ __('Item Two Link') }}"
                                                        placeholder="{{ __('Enter Item Two Link') }}"
                                                        value="{{ $sectionData?->global_content?->item_two_link }}"
                                                        required="true" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="counter" role="tabpanel"
                                            aria-labelledby="counter-tab">
                                            <div class="row">
                                                <div
                                                    class="form-group col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-input type="number" id="counter_one"
                                                        name="counter_one" label="{{ __('Counter One') }}"
                                                        placeholder="{{ __('Enter Counter One') }}"
                                                        value="{{ $sectionData?->global_content?->counter_one }}" />
                                                </div>
                                                <div
                                                    class="form-group col-md-{{ $code == $languages->first()->code ? '4' : '6' }}">
                                                    <x-admin.form-input id="counter_one_title" data-translate="true"
                                                        name="counter_one_title" label="{{ __('Counter One Title') }}"
                                                        placeholder="{{ __('Enter Counter One Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->counter_one_title }}"
                                                        required="true" />
                                                </div>
                                                <div
                                                    class="form-group col-md-{{ $code == $languages->first()->code ? '4' : '6' }}">
                                                    <x-admin.form-input id="counter_one_sub_title" data-translate="true"
                                                        name="counter_one_sub_title"
                                                        label="{{ __('Counter One Sub Title') }}"
                                                        placeholder="{{ __('Enter Counter One Sub Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->counter_one_sub_title }}"
                                                        required="true" />
                                                </div>

                                                <div
                                                    class="form-group col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-input type="number" id="counter_two"
                                                        name="counter_two" label="{{ __('Counter Two') }}"
                                                        placeholder="{{ __('Enter Counter Two') }}"
                                                        value="{{ $sectionData?->global_content?->counter_two }}" />
                                                </div>
                                                <div
                                                    class="form-group col-md-{{ $code == $languages->first()->code ? '4' : '6' }}">
                                                    <x-admin.form-input id="counter_two_title" data-translate="true"
                                                        name="counter_two_title" label="{{ __('Counter Two Title') }}"
                                                        placeholder="{{ __('Enter Counter Two Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->counter_two_title }}"
                                                        required="true" />
                                                </div>
                                                <div
                                                    class="form-group col-md-{{ $code == $languages->first()->code ? '4' : '6' }}">
                                                    <x-admin.form-input id="counter_two_sub_title" data-translate="true"
                                                        name="counter_two_sub_title"
                                                        label="{{ __('Counter Two Sub Title') }}"
                                                        placeholder="{{ __('Enter Counter Two Sub Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->counter_two_sub_title }}"
                                                        required="true" />
                                                </div>

                                                <div
                                                    class="form-group col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                    <x-admin.form-input type="number" id="counter_three"
                                                        name="counter_three" label="{{ __('Counter Three') }}"
                                                        placeholder="{{ __('Enter Counter Three') }}"
                                                        value="{{ $sectionData?->global_content?->counter_three }}" />
                                                </div>
                                                <div
                                                    class="form-group col-md-{{ $code == $languages->first()->code ? '4' : '6' }}">
                                                    <x-admin.form-input id="counter_three_title" data-translate="true"
                                                        name="counter_three_title"
                                                        label="{{ __('Counter Three Title') }}"
                                                        placeholder="{{ __('Enter Counter Three Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->counter_three_title }}"
                                                        required="true" />
                                                </div>
                                                <div
                                                    class="form-group col-md-{{ $code == $languages->first()->code ? '4' : '6' }}">
                                                    <x-admin.form-input id="counter_three_sub_title" data-translate="true"
                                                        name="counter_three_sub_title"
                                                        label="{{ __('Counter Three Sub Title') }}"
                                                        placeholder="{{ __('Enter Counter Three Sub Title') }}"
                                                        value="{{ $sectionData?->getTranslation($code)?->content?->counter_three_sub_title }}"
                                                        required="true" />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade" id="bg-image" role="tabpanel"
                                            aria-labelledby="bg-image-tab">
                                            <div
                                                class="form-group {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                <x-admin.form-image-preview :label="__('Background Image')"
                                                    div_id="background-image-preview" label_id="background-image-label"
                                                    input_id="background-image-upload" name="background_image"
                                                    :image="$sectionData?->global_content?->background_image" required="0" />
                                            </div>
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
