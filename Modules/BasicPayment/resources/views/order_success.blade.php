@extends('frontend.layouts.master')

@section('meta_title', __('Order Completed'))


@section('contents')
    <x-frontend.breadcrumb :title="__('Order Completed')" />

    <section class="wsus__cart_view pt_100">
        <div class="container">
            <div class="wsus__cart_area">
                <div class="row">
                    <div class="col-xl-5 col-sm-10 col-md-8 col-lg-7 m-auto wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__cart_empty_text">
                            <img src="{{ asset('uploads/website-images/payment_success_img.jpg') }}" alt="{{__('Order Completed')}}" class="w-auto">
                            <h4 class="my-2 text-center">{{ __('For check more details you can go to your dashboard') }}</h4>
                            <a class="common_btn2" href="{{ route('dashboard') }}">{{ __('Go to Dashboard') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection