@extends('admin.master_layout')
@section('title')
    <title>{{ __('Intro') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Intro') . ' (' .$theme_info->title .')' }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Intro') => '#',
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
                                                href="{{ route('admin.hero-section.index', ['code' => $language->code]) }}"><i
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
                                <x-admin.form-title :text="__('Intro')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.dashboard')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.hero-section.update', ['code' => $code]) }}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        @if ($setting?->site_theme != $themes::MAIN->value)
                                            <div class="col-12 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                                <div class="form-group">
                                                    <x-admin.form-image-preview name="image" :image="$heroSection?->global_content?->image"
                                                        required="0" />
                                                </div>
                                            </div>
                                        @endif
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <x-admin.form-input id="title" data-translate="true" name="title"
                                                    label="{{ __('Title') }}" placeholder="{{ __('Enter Title') }}"
                                                    value="{{ $heroSection?->getTranslation($code)?->content?->title }}"
                                                    required="true" />
                                            </div>
                                        </div>

                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <x-admin.form-textarea id="sub_title" name="sub_title"
                                                    label="{{ __('Sub Title') }}"
                                                    placeholder="{{ __('Enter Sub Title') }}" data-translate="true"
                                                    value="{{ $heroSection?->getTranslation($code)?->content?->sub_title }}"
                                                    maxlength="255" required="true" />
                                            </div>
                                        </div>
                                        <div class="col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <div class="form-group">
                                                <x-admin.form-input type="number" id="total_sold" name="total_sold"
                                                    label="{{ __('Total sold') }}"
                                                    placeholder="{{ __('Enter Total sold') }}"
                                                    value="{{ $heroSection?->global_content?->total_sold }}" />
                                            </div>
                                        </div>
                                        <div class="col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <div class="form-group">
                                                <x-admin.form-input type="number" id="total_product" name="total_product"
                                                    label="{{ __('Total Product') }}"
                                                    placeholder="{{ __('Enter Total Product') }}"
                                                    value="{{ $heroSection?->global_content?->total_product }}" />
                                            </div>
                                        </div>
                                        <div class="col-md-4 {{ $code == $languages->first()->code ? '' : 'd-none' }}">
                                            <div class="form-group">
                                                <x-admin.form-input type="number" id="total_user" name="total_user"
                                                    label="{{ __('Total User') }}"
                                                    placeholder="{{ __('Enter Total User') }}"
                                                    value="{{ $heroSection?->global_content?->total_user }}" />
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
    @if ($code == $languages->first()->code && $setting?->site_theme != $themes::MAIN->value)
        <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
        <script>
            'use strict';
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
    @endif
    <script>
        'use strict';

        $('#translate-btn').on('click', function() {
            translateAllTo("{{ $code }}");
        })
    </script>
@endpush
