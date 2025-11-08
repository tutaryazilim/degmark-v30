@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['pricing_plan']['seo_title'])
@section('meta_description', $seo_setting['pricing_plan']['seo_description'])


@section('contents')
    <x-frontend.breadcrumb :title="__('Pricing Plan')" />

    <section class="wsus__pricing pt_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 m-auto">
                    <div class="wsus__section_heading mb_20">
                        <h5>{{ __('Our Pricing Plan') }}</h5>
                        <h2>{{ __('Pricing For Your Company') }}</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @foreach ($subscription_plans as $subscription_plan)
                    <div class="col-xl-4 col-md-6">
                        <div class="wsus__single_pricing">
                            <h2>
                                <sup>{{ session('currency_icon', "$") }}</sup>{{ currency($subscription_plan?->plan_price, false) }}
                            </h2>
                            <div class="icon">
                                <img src="{{ asset($subscription_plan?->icon) }}" alt="{{ $subscription_plan?->plan_name }}"
                                    class="img-fluid w-100">
                            </div>
                            <div class="wsus__single_pricing_list">
                                <h3>{{ $subscription_plan?->plan_name }}</h3>
                                <ul>
                                    <li class="{{$subscription_plan?->upload_products ? '' : 'text-decoration-line-through'}}">{{ __('Upload') }} {{ $subscription_plan?->upload_products }} {{ __('products to your store') }}</li>
                                    <li class="{{$subscription_plan?->featured_product_limit ? '' : 'text-decoration-line-through'}}">{{ __('Set') }} {{ $subscription_plan?->featured_product_limit }} {{ __('featured products') }}
                                    </li>
                                        <li class="{{$subscription_plan?->feature_duration_days ? '' : 'text-decoration-line-through'}}">{{ __('Each product will be featured for') . " {$subscription_plan?->feature_duration_days} " . __('days') }}
                                        </li>
                                </ul>
                                @if ($subscription_plan?->plan_price > 0)
                                    <a
                                        class="common_btn"href="{{ route('subscription.payment', $subscription_plan?->id) }}">{{ __('Purchase Now') }}</a>
                                @else
                                    <a
                                        class="common_btn"href="{{ route('subscription.free-plan', $subscription_plan?->id) }}">{{ __('Trail Now') }}</a>
                                @endif

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
