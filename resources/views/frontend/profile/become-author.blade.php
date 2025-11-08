@extends('frontend.layouts.master')

@section('meta_title', __('Become author'))

@section('contents')
    <section class="wsus__become_author pt_150">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="wsus__author_header">
                        <h1 class="wow fadeInLeft" data-wow-duration="1s">{{ $become_author?->top_title }}</h1>
                        <a href="javascript:;" onclick="event.preventDefault(); $('#become-author-form').submit();"
                            class="common_btn wow fadeInRight" data-wow-duration="1s">{{ __('Become an Author') }}</a>
                        <form id="become-author-form" action="{{ route('become.author') }}" method="POST" class="d-none">
                            @csrf
                        </form>

                        <div class="background_animi_area author_bg_animi">
                            <ul class="bg_animation">
                                <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
                            </ul>
                            <ul class="bg_animation bg_animation_r">
                                <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
                                <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wsus__author_benefits_area pt_230 pb_70">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__author_benefits">
                            <div class="img">
                                <img src="{{ asset($become_author?->item_one_image) }}" alt="icon"
                                    class="img-fluid w-100">
                            </div>
                            <h3>{{ $become_author?->item_one_title }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__author_benefits">
                            <div class="img">
                                <img src="{{ asset($become_author?->item_two_image) }}" alt="icon"
                                    class="img-fluid w-100">
                            </div>
                            <h3>{{ $become_author?->item_two_title }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__author_benefits">
                            <div class="img">
                                <img src="{{ asset($become_author?->item_three_image) }}" alt="icon"
                                    class="img-fluid w-100">
                            </div>
                            <h3>{{ $become_author?->item_three_title }}</h3>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__author_benefits">
                            <div class="img">
                                <img src="{{ asset($become_author?->item_four_image) }}" alt="icon"
                                    class="img-fluid w-100">
                            </div>
                            <h3>{{ $become_author?->item_four_title }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wsus__author_about pt_100 pb_100">
            <div class="container">
                <div class="row justify-content-between">
                    <div class="col-xl-5 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                        <div class="wsus__about_img">
                            <img src="{{ asset($become_author?->image) }}" alt="about us" class="img-fluid w-100">
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                        <div class="wsus__about_text">
                            <h2>{!! strip_tags(clean($become_author?->title), '<span>') !!}</h2>

                            {!! clean($become_author?->description) !!}

                            <a class="common_btn2" href="{{ route('contact') }}">{{ __('Contact us') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if (ourTeam()->count() > 0)
            <div class="wsus__team pb_95" style="background: url({{ asset('frontend/images/team_bg.jpg') }});">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                            <div class="wsus__section_heading mb_25">
                                <h5>{{ __('Save time with pre-installed software') }}.</h5>
                                <h2>{{ __('Meet Our Expertise Team') }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="row team_slider">
                        @foreach (ourTeam() as $our_team)
                            <div class="col-xl-4 wow fadeInUp" data-wow-duration="1s">
                                <div class="wsus__single_team">
                                    <div class="wsus__single_team_img">
                                        <img src="{{ asset($our_team?->image) }}" alt="{{ $our_team?->name }}"
                                            class="img-fluid w-100">
                                        <ul>
                                            <li><a href="{{ $our_team?->facebook }}"><i
                                                        class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="{{ $our_team?->linkedin }}"><i
                                                        class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href="{{ $our_team?->twitter }}"><i class="fab fa-twitter"></i></a>
                                            </li>
                                            <li><a href="{{ $our_team?->instagram }}"><i
                                                        class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                    <div class="wsus__single_team_text">
                                        <h4>{{ $our_team?->name }}</h4>
                                        <p>{{ $our_team?->designation }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
        <div class="wsus__categories author_categories pt_95 pb_245">
            <div class="container">
                <div class="row">
                    <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__section_heading mb_25">
                            <h5>{{ __('Seamless Solutions for a Smarter Digital Experience') }}</h5>
                            <h2>{{ __('Browse Best Categories') }}</h2>
                        </div>
                    </div>
                </div>
                <div class="row">
                    @foreach (mainCategories() as $key => $category)
                        <div class="col wow fadeInUp" data-wow-duration="1s">
                            <div class="wsus__categories_item">
                                <div class="icon">
                                    <img src="{{ asset($category?->image) }}" alt="{{ $category?->name }}"
                                        class="img-fluid w-100">
                                </div>
                                <h3>{{ $category?->name }}</h3>
                                <a class="view_all" href="{{ $category?->getLink() }}">{{ __('View All') }} <i
                                        class="far fa-long-arrow-right"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </section>
@endsection
