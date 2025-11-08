@extends('admin.master_layout')
@section('title')
    <title>{{ __('Update Page') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Update Page') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Update Page') => '#',
            ]" />
            <div class="section-body row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header gap-3 justify-content-between align-items-center">
                            <h5 class="m-0 service_card">{{ __('Available Translations') }}</h5>
                            @if ($code !== $languages->first()->code && checkAdminHasPermission('page.update'))
                                <x-admin.button id="translate-btn" :text="__('Translate')" />
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="lang_list_top">
                                <ul class="lang_list">
                                    @foreach (allLanguages() as $language)
                                        <li>
                                            <a id="{{ request('code') == $language->code ? 'selected-language' : '' }}"
                                                href="{{ route('admin.become-author.index', ['code' => $language->code]) }}">
                                                <i
                                                    class="fas {{ request('code') == $language->code ? 'fa-eye' : 'fa-edit' }}"></i>
                                                {{ $language->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-2 alert alert-danger" role="alert">
                                @php
                                    $current_language = $languages->where('code', request()->get('code'))->first();
                                @endphp
                                <p>{{ __('Your editing mode') }} :
                                    <b>{{ $current_language?->name }}</b>
                                </p>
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
                                <x-admin.form-title :text="__('Update Page')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.dashboard')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form
                                    action="{{ route('admin.become-author.update', ['code' => $code]) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="form-group col-md-12 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :image="$page?->item_one_image" name="item_one_image" required="0" div_id="image-preview-one" label_id="image-label-one"
                                                input_id="image-upload-one" label="{{ __('Item One Existing Icon') }}" button_label="{{ __('Update Icon') }}"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-admin.form-input id="item_one_title" name="item_one_title" label="{{ __('Item One Title') }}"
                                                placeholder="{{ __('Enter Item One Title') }}"
                                                value="{{ old('item_one_title', $page?->getTranslation($code)?->item_one_title) }}" required="true" data-translate="true"/>
                                        </div>

                                        <div class="form-group col-md-12 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :image="$page?->item_two_image" name="item_two_image" required="0" div_id="image-preview-two" label_id="image-label-two"
                                                input_id="image-upload-two" label="{{ __('Item Two Existing Icon') }}" button_label="{{ __('Update Icon') }}"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-admin.form-input id="item_two_title" name="item_two_title" label="{{ __('Item Two Title') }}"
                                                placeholder="{{ __('Enter Item Two Title') }}"
                                                value="{{ old('item_two_title', $page?->getTranslation($code)?->item_two_title) }}" required="true" data-translate="true"/>
                                        </div>

                                        <div class="form-group col-md-12 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :image="$page?->item_three_image" name="item_three_image" required="0" div_id="image-preview-three" label_id="image-label-three"
                                                input_id="image-upload-three" label="{{ __('Item Three Existing Icon') }}" button_label="{{ __('Update Icon') }}"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-admin.form-input id="item_three_title" name="item_three_title" label="{{ __('Item Three Title') }}"
                                                placeholder="{{ __('Enter Item Three Title') }}"
                                                value="{{ old('item_three_title', $page?->getTranslation($code)?->item_three_title) }}" required="true" data-translate="true"/>
                                        </div>

                                        <div class="form-group col-md-12 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :image="$page?->item_four_image" name="item_four_image" required="0" div_id="image-preview-four" label_id="image-label-four"
                                                input_id="image-upload-four" label="{{ __('Item Four Existing Icon') }}" button_label="{{ __('Update Icon') }}"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-admin.form-input id="item_four_title" name="item_four_title" label="{{ __('Item Four Title') }}"
                                                placeholder="{{ __('Enter Item Four Title') }}"
                                                value="{{ old('item_four_title', $page?->getTranslation($code)?->item_four_title) }}" required="true" data-translate="true"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-admin.form-input id="top_title" name="top_title" label="{{ __('Top Title') }}"
                                                placeholder="{{ __('Enter Top Title') }}"
                                                value="{{ old('top_title', $page?->getTranslation($code)?->top_title) }}" required="true" data-translate="true"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <x-admin.form-input id="title" name="title" label="{{ __('Title') }}"
                                                placeholder="{{ __('Enter Title') }}"
                                                value="{{ old('title', $page?->getTranslation($code)?->title) }}" required="true" data-translate="true"/>
                                                <code>{{__('wrap your word with [] for colorful title')}}</code>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <x-admin.form-editor id="description" name="description"
                                                label="{{ __('Description') }}" value="{!! $page?->getTranslation($code)?->description !!}"
                                                required="true" data-translate="true"/>
                                        </div>
                                        <div class="form-group col-md-12 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <x-admin.form-image-preview :image="$page?->image" required="0"/>
                                        </div>

                                    </div>
                                    <div class="row">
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
    @if ($code == $languages->first()->code)
        <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
        <script>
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
            $.uploadPreview({
                input_field: "#image-upload-four",
                preview_box: "#image-preview-four",
                label_field: "#image-label-four",
                label_default: "{{ __('Choose Icon') }}",
                label_selected: "{{ __('Change Icon') }}",
                no_label: false,
                success_callback: null
            });
            $.uploadPreview({
                input_field: "#image-upload",
                preview_box: "#image-preview",
                label_field: "#image-label",
                label_default: "{{ __('Choose Image') }}",
                label_selected: "{{ __('Change Image') }}",
                no_label: false,
                success_callback: null
            });
        </script>
    @else
        <script>
            'use strict';
            $('#translate-btn').on('click', function() {
                translateAllTo("{{ $code }}");
            })
        </script>
    @endif
@endpush
