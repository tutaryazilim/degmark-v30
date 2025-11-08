@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['faq_page']['seo_title'])
@section('meta_description', $seo_setting['faq_page']['seo_description'])


@section('contents')
    <x-frontend.breadcrumb :title="__('FAQs')" />

    <section class="wsus__contact_us pt_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-7 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__faq_text">
                        <h3>{{__('Frequently asked questions')}}</h3>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            @foreach ($faqs as $faq)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-heading{{ $faq?->id }}">
                                    <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapse{{ $faq?->id }}" aria-expanded="false"
                                        aria-controls="flush-collapse{{ $faq?->id }}">
                                        {{ $loop->iteration }}. {{ $faq?->question }}
                                    </button>
                                </h2>
                                <div id="flush-collapse{{ $faq?->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show':'' }}"
                                    aria-labelledby="flush-heading{{ $faq?->id }}" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <p>
                                            {!! clean($faq?->answer) !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @endforeach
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