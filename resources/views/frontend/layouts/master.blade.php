<!DOCTYPE html>
@if (session()->get('text_direction') == 'rtl')
    <html class="no-js" lang="en" dir="rtl">
@else
    <html class="no-js" lang="en">
@endif

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('meta_title', $setting?->app_name)</title>
    <meta name="description" content="@yield('meta_description', '')">
    <meta name="robots"
        content="{{ $setting?->search_engine_indexing === 'inactive' ? 'noindex, nofollow' : 'index, follow' }}">
    <link rel="icon" type="image/png" href="{{ asset($setting?->favicon) }}">

    @stack('custom_meta')

    @include('frontend.layouts.styles')
    @include('frontend.layouts.header-scripts')
</head>

@php
    $active_theme = session()->has('demo_theme') ? session()->get('demo_theme') : DEFAULT_HOMEPAGE;
@endphp

<body class="home_{{ $active_theme }}">
    @if ($setting?->googel_tag_status == 'active')
        <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $setting?->googel_tag_id }}"
                height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    <header>
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__header_content d-flex flex-wrap justify-content-between">
                        <ul class="wsus__header_left d-flex flex-wrap gap-2">
                            @if (allLanguages()?->where('status', 1)->count() > 1)
                                <li class="language-select-item select_item">
                                    <form id="setLanguageHeader" action="{{ route('set-language') }}" method="get">
                                        <select class="select_js" name="code">
                                            @forelse (allLanguages()?->where('status', 1) as $language)
                                                <option value="{{ $language->code }}"
                                                    {{ getSessionLanguage() == $language->code ? 'selected' : '' }}>
                                                    {{ $language->name }}
                                                </option>
                                            @empty
                                                <option value="en"
                                                    {{ getSessionLanguage() == 'en' ? 'selected' : '' }}>
                                                    {{ __('English') }}
                                                </option>
                                            @endforelse
                                        </select>
                                    </form>
                                </li>
                            @endif
                            @if (allCurrencies()?->where('status', 'active')->count() > 1)
                                <li class="select_item">
                                    <form id="setCurrencyHeader" action="{{ route('set-currency') }}" method="get">
                                        <select class="select_js" name="currency">
                                            @forelse (allCurrencies()?->where('status', 'active') as $currency)
                                                <option value="{{ $currency->currency_code }}"
                                                    {{ getSessionCurrency() == $currency->currency_code ? 'selected' : '' }}>
                                                    {{ $currency->currency_name }}
                                                </option>
                                            @empty
                                                <option value="USD"
                                                    {{ getSessionCurrency() == 'USD' ? 'selected' : '' }}>
                                                    {{ __('USD') }}
                                                </option>
                                            @endforelse
                                        </select>
                                    </form>
                                </li>
                            @endif
                        </ul>
                        <ul class="wsus__header_right d-flex flex-wrap d-none d-md-flex">
                            @foreach (socialLinks() as $social)
                                <li><a target="_blank" href="{{ $social->link }}">{{ $social->title }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- header-area -->
    @include("frontend.layouts.header.{$active_theme}")
    <!-- main-area -->
    @yield('contents')
    <!-- footer-area -->
    @php
        $subscription_section = Modules\Frontend\app\Models\Section::whereHas('home', function ($q) use (
            $active_theme,
        ) {
            $q->where('slug', $active_theme);
        })
            ->where('name', 'subscription_box_section')
            ->first();

        $item_sold = Modules\Order\app\Models\OrderItem::whereRelation('order','payment_status',App\Enums\OrderStatus::COMPLETED)->count();
        $total_earning = Modules\Order\app\Models\OrderItem::whereRelation('order','payment_status',App\Enums\OrderStatus::COMPLETED)->sum('price');
    @endphp
    @include("frontend.layouts.footer.{$active_theme}", [
        'subscription_section' => $subscription_section,
        'item_sold' => $item_sold,
        'total_earning' => $total_earning,
    ])

    <!-- Scroll To Top -->
    <div class="wsus__scroll_btn">
        <span><i class="fas fa-arrow-alt-up"></i></span>
    </div>

    <!-- JS here -->
    @include('frontend.layouts.scripts')
</body>

</html>
