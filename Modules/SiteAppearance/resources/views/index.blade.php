@extends('admin.master_layout')
@section('title')
    <title>{{ __('Themes') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Themes') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Themes') => '#',
            ]" />
            <div class="section-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <form onchange="$(this).trigger('submit')" action="{{ route('admin.show.all.homepage') }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')
                                    <label class="d-flex align-items-center mb-0">
                                        <input type="hidden" value="0" name="show_all_homepage"
                                            class="custom-switch-input">
                                        <input {{ $setting?->show_all_homepage == '1' ? 'checked' : '' }} type="checkbox"
                                            value="1" name="show_all_homepage" class="custom-switch-input">
                                        <span class="custom-switch-indicator"></span>
                                        <span class="custom-switch-description">{{ __('Show All Homepage') }}</span>
                                    </label>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach ($themes as $theme)
                        @php
                            $is_active = DEFAULT_HOMEPAGE == $theme?->name;
                        @endphp
                        <div class="col-md-6 col-lg-4 col-xl-3 theme_item">
                            <h6 class="text-center d-flex justify-content-center gap-1">
                                {{ $theme?->title }}
                                @if ($is_active)
                                    <div class="badges">
                                        <span class="badge badge-success m-0">{{ __('Active') }}</span>
                                    </div>
                                @endif
                            </h6>
                            <div class="theme_screenshot shadow">
                                <img src="{{ asset($theme?->screenshot) }}" alt="{{ $theme?->title }}">
                            </div>
                            @unless ($is_active)
                                <form id="theme-update-{{ $theme?->name }}"
                                    action="{{ route('admin.site-appearance.update') }}" method="POST" class="d-none">
                                    @csrf
                                    @method('PUT')
                                    <x-admin.form-input type="hidden" id="{{ $theme?->name }}" name="theme"
                                        value="{{ $theme?->name }}" required />
                                </form>
                                <x-admin.button class="change-theme" data-theme="{{ $theme?->name }}"  :text="__('Activate')" />
                            @endunless
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
@push('css')
    <style>
        .theme_item {
            position: relative;
        }

        .theme_item button {
            position: absolute;
            bottom: 32px;
            left: 50%;
            transform: translateX(-50%) translateY(16px);
            opacity: 0;
            transition: all 0.5s ease-in-out;
            pointer-events: none;
            box-shadow: none;
        }

        .theme_item:hover button {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .theme_screenshot {
            overflow: hidden;
            width: 100%;
            height: 480px;
            border: 2px solid #b3b3b3;
            border-radius: 5px;
            display: block;
            margin: 0 auto 1rem;
        }

        .theme_screenshot img {
            object-fit: cover;
            overflow: hidden;
            transition: transform 5s ease-in-out;
            width: 100%;
        }

        .theme_screenshot img:hover {
            transform: translateY(calc(-100% + 480px));
            transition: transform 6s ease-in-out;
            -webkit-transition: transform 6s ease-in-out;
            -moz-transition: transform 6s ease-in-out;
            -ms-transition: transform 6s ease-in-out;
            -o-transition: transform 6s ease-in-out;
            -webkit-transform: translateY(calc(-100% + 480px));
            -moz-transform: translateY(calc(-100% + 480px));
            -ms-transform: translateY(calc(-100% + 480px));
            -o-transform: translateY(calc(-100% + 480px));
        }
    </style>
@endpush
@push('js')
    <script>
        "use strict"
        $(document).on('click', '.change-theme', function () {
            var theme = $(this).data('theme');
            var form = $('#theme-update-' + theme).submit();
        });
    </script>
@endpush
