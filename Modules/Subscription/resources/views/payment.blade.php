@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['checkout_page']['seo_title'])
@section('meta_description', $seo_setting['checkout_page']['seo_description'])

@section('contents')
    <x-frontend.breadcrumb :title="__('Checkout')" />

    <section class="wsus__checkout pt_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7">
                    <div id="show_currency_notifications">
                        <div class="alert alert-warning d-none"></div>
                    </div>
                    <div class="wsus__checkout_text wow fadeInUp" data-wow-duration="1s">
                        <h3>{{ __('Select your payment method') }}</h3>
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            @foreach ($activeGateways as $gatewayKey => $gatewayDetails)
                                <li class="nav-item {{ $loop->first ? 'active' : '' }}">
                                    <button data-url="{{ route('place.order', ['method' => $gatewayKey, 'subscription' => $subscription_plan?->id]) }}" class="nav-link {{ $loop->first ? 'active' : '' }} payment-method"
                                        data-bs-toggle="pill" data-method="{{ $gatewayKey }}">
                                        <img src="{{ asset($gatewayDetails['logo']) }}" alt="{{ $gatewayDetails['name'] }}"
                                            class="img-fluis w-100">
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <div class="wsus__checkout_footer">
                            <button class="common_btn place-order-btn" type="button">{{ __('Payment Now') }}</button>
                            <p class="terms_condition">{{ __('By clicking on the button you agree to the') }} <a
                                    target="_blank" href="{{ route('privacy-policy') }}">{{ __('Privacy Policy') }}</a>
                                {{ __('and') }} <a target="_blank"
                                    href="{{ route('terms-condition') }}">{{ __('Terms and Conditions') }}</a>.</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="wsus__checkout_sidebar">
                        <h3>{{ __('Order Summary') }}</h3>
                        <ul>
                                <li>
                                    <div class="img">
                                        <a href="javascript:;">
                                            <img src="{{ asset($subscription_plan?->icon) }}"
                                                alt="{{$subscription_plan?->plan_name}}" class="img-fluid w-100">
                                        </a>
                                    </div>
                                    <div class="text">
                                        <a href="javascript:;">{{$subscription_plan?->plan_name}}</a>
                                        <h3>{{ currency($subscription_plan?->plan_price) }}</h3>
                                    </div>
                                </li>
                        </ul>
                        <div class="wsus__checkout_sidebar_price">
                            <p class="total border-top-0">{{ __('Total') }} <span>{{ currency($subscription_plan?->plan_price) }}</span> </p>
                        </div>
                        @php
                            $payable_amount = $subscription_plan?->plan_price;
                        @endphp
                        @if ($payable_amount > 0)
                            <div class="wsus__checkout_sidebar_price">
                                <h5 class="mb-3">{{ __('Payable With Charge') }}</h5>
                                @php
                                    $currency = getSessionCurrency();
                                @endphp

                                @foreach ($activeGateways as $gatewayKey => $gatewayDetails)
                                    @if ($paymentService->isCurrencySupported($gatewayKey))
                                        @php
                                            $payableDetails = $paymentService->getPayableAmount(
                                                $gatewayKey,
                                                $payable_amount,
                                            );
                                        @endphp
                                        
                                        <p class="mb-1 d-flex justify-content-between">
                                            {{ $gatewayDetails['name'] }}:
                                            <span>{{ $payableDetails->payable_with_charge }}
                                                {{ $currency }}</span>
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('frontend_js')
    <script src="{{asset('frontend/js/checkout.js')}}"></script>
@endpush
