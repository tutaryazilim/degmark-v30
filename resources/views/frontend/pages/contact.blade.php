@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['contact_page']['seo_title'])
@section('meta_description', $seo_setting['contact_page']['seo_description'])


@section('contents')
    <x-frontend.breadcrumb :title="__('Contact us')" />

    <section class="wsus__contact_us pt_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-7 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__contact_info">
                        <h3>{{ __('Contact Information') }}</h3>
                        <p>
                            {{ __('Fill the form below or write us .We will try our to help you as soon as possible.') }}
                        </p>
                        <div class="row">
                            <div class="col-xl-6 col-md-6">
                                <div class="wsus__contact_single_info">
                                    <span><i class="fas fa-phone-alt"></i></span>
                                    <h4>{{__('Phone')}}</h4>
                                    <a href="tel:{{ $contactSection?->phone }}">{!!  nl2br($contactSection?->phone) !!}</a>
                                    <a href="tel:{{ $contactSection?->phone_two }}">{!!  nl2br($contactSection?->phone_two) !!}</a>
                                </div>
                            </div>
                            <div class="col-xl-6 col-md-6">
                                <div class="wsus__contact_single_info">
                                    <span><i class="fas fa-envelope"></i></span>
                                    <h4>{{__('Email')}}</h4>
                                    <a href="mailto:{{ $contactSection?->email }}">{!! nl2br($contactSection?->email) !!}</a>
                                    <a href="mailto:{{ $contactSection?->email_two }}">{!! nl2br($contactSection?->email_two) !!}</a>
                                </div>
                            </div>
                            <div class="col-xl-12">
                                <div class="wsus__contact_map">
                                    <div class="text">
                                        <span><i class="fas fa-map-marker-alt"></i></span>
                                        <h4>{{__('Address')}}</h4>
                                        <p>
                                            {{ $contactSection?->address }}
                                        </p>
                                    </div>
                                    <div class="map">
                                        <iframe src="{{ $contactSection?->map}}" allowfullscreen=""></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-5 wow fadeInRight" data-wow-duration="1s">
                    <div class="wsus__contact_form">
                        <h3>{{__('Have Any Question')}}</h3>
                        <form id="contact-form" action="{{ route('send-contact-message') }}" method="POST">
                            <div class="row">
                                <div class="col-12">
                                    <div class="wsus__contact_form_single">
                                        <label>{{__('Name')}}*</label>
                                        <input type="text" name="name" placeholder="{{__('Name')}}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="wsus__contact_form_single">
                                        <label>{{__('Email')}}*</label>
                                        <input type="text" name="email" placeholder="{{__('Email')}}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="wsus__contact_form_single">
                                        <label>{{__('Phone')}}</label>
                                        <input type="text" name="phone" placeholder="{{__('Phone')}}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="wsus__contact_form_single">
                                        <label>{{__('Subject')}}*</label>
                                        <input type="text" name="subject" placeholder="{{__('Subject')}}">
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="wsus__contact_form_single">
                                        <label>{{__('Message')}}*</label>
                                        <textarea rows="8" name="message" placeholder="{{__('Type your message here')}}"></textarea>
                                    </div>
                                </div>
                                @if ($setting?->recaptcha_status == 'active')
                                <div class="col-xl-12">
                                    <div class="wsus__single_com mb_10">
                                        <div class="g-recaptcha" data-sitekey="{{ $setting?->recaptcha_site_key  }}"></div>
                                    </div>
                                </div>
                                @endif
                                <div class="col-12">
                                    <div class="wsus__contact_form_single">
                                        <button class="common_btn" type="submit">{{__('Send Messages')}}</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection