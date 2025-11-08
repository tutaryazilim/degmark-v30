@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['about_page']['seo_title'])
@section('meta_description', $seo_setting['about_page']['seo_description'])

@section('contents')
    <x-frontend.breadcrumb :title="__('About')" />

    <section class="wsus__about_page">

        <div class="wsus__about_us pt_100 pb_100">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-xl-5 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                        <div class="wsus__about_img">
                            <img src="{{ $about_us?->image }}" alt="{{ $about_us?->title }}" class="img-fluid w-100">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                        <div class="wsus__about_text">

                            <h2>{!! clean(processText($about_us?->title)) !!}</h2>

                            {!! clean($about_us?->description) !!}

                            <a class="common_btn2" href="{{ route('contact') }}">{{ __('Contact us') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if (sectionSettings()?->our_team_about_section)
            <div class="wsus__team pt_95 pb_95" style="background: url({{ asset('frontend/images/team_bg.jpg') }});">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                            <div class="wsus__section_heading mb_25">
                                <h5>{{ __('Get to Know the People Behind the Success') }}</h5>
                                <h2>{{ __('Meet Our Expert Team') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row team_slider">
                        @foreach ($teams as $team)
                            <div class="col-xl-4 wow fadeInUp" data-wow-duration="1s">
                                <div class="wsus__single_team">
                                    <div class="wsus__single_team_img">
                                        <img src="{{ asset($team?->image) }}" alt="{{ $team?->name }}"
                                            class="img-fluid w-100">
                                        <ul>
                                            <li><a href="{{ $team?->facebook }}"><i class="fab fa-facebook-f"></i></a>
                                            </li>
                                            <li><a href="{{ $team?->linkedin }}"><i class="fab fa-linkedin-in"></i></a>
                                            </li>
                                            <li><a href="{{ $team?->twitter }}"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="{{ $team?->instagram }}"><i class="fab fa-instagram"></i></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="wsus__single_team_text">
                                        <h4>{{ $team?->name }}</h4>
                                        <p>{{ $team?->designation }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        @if (sectionSettings()?->why_choose_us_about_section)
            @include("frontend.pages.about.{$theme_name}.why-choose-us-area")
        @endif
    </section>
    @if (sectionSettings()?->testimonial_about_section)
        <section class="wsus__testimonial pt_95 pb_100">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__section_heading mb_40">
                            <h5>{{ __('See What Our Customers Are Saying') }}</h5>
                            <h2>{{ __('Our Customer feedback') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row testi_slider">
                    @foreach ($testimonials as $testimonial)
                        <div class="col-xl-6 wow fadeInUp" data-wow-duration="1s">
                            <div class="wsus__testimonial_item">
                                <p class="description">
                                    {!! clean($testimonial?->comment) !!}
                                </p>
                                <p class="rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($testimonial?->rating))
                                            <i class="fas fa-star"></i>
                                        @elseif ($i - 0.5 <= $testimonial?->rating)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </p>
                                <div class="wsus__testimonial_footer d-flex flex-wrap">
                                    <div class="img">
                                        <img src="{{ asset($testimonial?->image) }}" alt="testimonial"
                                            class="img-fluid w-100">
                                    </div>
                                    <div class="text">
                                        <h4>{{ $testimonial?->name }}</h4>
                                        <p>{!! clean($testimonial?->designation) !!}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (sectionSettings()?->partner_about_section)
        <div class="wsus__brand">
            <div class="container">
                <div class="row">
                    <div class="col-12 mb_30 wow fadeInUp" data-wow-duration="1s">
                        <ul class="wsus__brand_item d-flex flex-wrap justify-content-center">
                            @foreach (partners() as $partner)
                                <li>
                                    <a href="{{ $partner?->url }}">
                                        <img src="{{ asset($partner?->image) }}" alt="{{ $partner?->name }}"
                                            class="img-fluid w-100">
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @if (sectionSettings()?->mobile_app_about_section)
        @include("frontend.pages.about.{$theme_name}.mobile-app")
    @endif

    @if (sectionSettings()?->blog_about_section)
        @include("frontend.pages.about.{$theme_name}.blog-area")
    @endif
@endsection
