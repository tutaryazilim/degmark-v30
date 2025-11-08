<footer class="mt_245" style="background: url({{ asset('frontend/images/footer_bg.png') }});">
    <div class="container">
        <div class="row">
            <div class="col-12 wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__subscribe"
                    style="background: url({{ asset($subscription_section?->global_content?->background_image) }});">
                    <div class="row">
                        <div class="col-xxl-6 col-xl-8 col-md-8">
                            <h2>{{ $subscription_section?->content?->title }}</h2>
                            <p>{{ $subscription_section?->content?->sub_title }}</p>
                            <form id="newsletter-form" action="{{route('newsletter-request')}}">
                                <input type="email" name="email" placeholder="{{__('Enter your email address')}}" required>
                                <button class="common_btn" type="submit">{{ __('Subscribe') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row justify-content-between mt_80">
            <div class="col-xl-2 col-md-4">
                <div class="wsus__footer_content">
                    <a class="footer_logo" href="{{ route('home') }}">
                        <img src="{{ asset($setting?->footer_logo_one) ?? '' }}" alt="{{ $setting?->app_name }}"
                            class="img-fluid w-100">
                    </a>
                    <ul>
                        @foreach (footerMenu() as $menu)
                            <li><a @if ($menu['open_new_tab']) target="_blank" @endif
                                    href="{{ $menu['link'] == '#' || empty($menu['link']) ? 'javascript:;' : url($menu['link']) }}">{{ $menu['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="wsus__footer_content">
                    <h4>{{ __('Important Link') }}</h4>
                    <ul>
                        @foreach (footerSecondMenu() as $menu)
                            <li><a @if ($menu['open_new_tab']) target="_blank" @endif
                                    href="{{ $menu['link'] == '#' || empty($menu['link']) ? 'javascript:;' : url($menu['link']) }}">{{ $menu['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-xl-2 col-md-4">
                <div class="wsus__footer_content">
                    <h4>{{ __('Quick Link') }}</h4>
                    <ul>
                        @foreach (footerThirdMenu() as $menu)
                            <li><a @if ($menu['open_new_tab']) target="_blank" @endif
                                    href="{{ $menu['link'] == '#' || empty($menu['link']) ? 'javascript:;' : url($menu['link']) }}">{{ $menu['label'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="col-xl-4 col-md-10">
                <div class="wsus__footer_counter">
                    <h4>{{ __('Market Analysis') }}</h4>
                    <p>{{ __('Save time with pre-configured environments that are ready to use') }}.</p>
                    <ul class="d-flex flex-wrap">
                        <li>
                            <h5 class="counter">{{ $item_sold }}</h5>
                            <p>{{ __('Item Sold') }}</p>
                        </li>
                        <li>
                            <h5 class="counter" data-icon="{{ session('currency_icon', '$') }}">{{ currency($total_earning, false, false) }}</h5>
                            <p>{{ __('Total Earnings') }}</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="wsus__footer_bottom mt_50">
        <div class="container max-width">
            <div class="row">
                <div class="col-xl-6 col-lg-6">
                    <div class="wsus__footer_copyright d-flex flex-wrap">
                        <ul class="d-flex flex-wrap">
                            @foreach (socialLinks() as $social)
                                <li><a aria-label="{{ $social->title }}" href="{{ $social->link }}"><i
                                            class="{{ $social->icon }}"></i></a></li>
                            @endforeach
                        </ul>
                        <p>{{ $setting?->copyright_text }}</p>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6">
                    <div class="wsus__footer_payment d-flex flex-wrap">
                        <p><a href="{{ $setting?->footer_community_link }}"
                                class="text-light">{{ __('Check Community here') }}</a> <i
                                class="far fa-angle-right"></i></p>
                        <div class="img">
                            <img src="{{ asset($setting?->footer_payment_image) }}" alt="{{ __('payment gateway') }}"
                                class="img-fluid w-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
