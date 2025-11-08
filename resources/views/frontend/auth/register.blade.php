@extends('frontend.layouts.master')

@section('meta_title', __('Register') . ' || ' . $setting->app_name)

@section('contents')
    <section class="wsus__login pt_180 pb_205">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-md-10 col-lg-7 m-auto wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__login_area">
                        <h2>{{ __('Create Account') }}</h2>
                        <form action="{{ route('register') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Name') }}*</label>
                                        <input type="text" name="name" placeholder="{{ __('Name') }}" value="{{old('name')}}">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Username') }}*</label>
                                        <input type="text" name="username" placeholder="{{ __('Username') }}" value="{{old('username')}}">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('email') }}*</label>
                                        <input type="email" name="email" placeholder="{{ __('example@gmail.com') }}" value="{{old('email')}}">
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Password') }}*</label>
                                        <input type="password" id="password" name="password" placeholder="*****">
                                        <span id="spain" class="eye" data-target="#password"><i id="icon"
                                                class="fas fa-eye-slash"></i></span>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('confirm Password') }}*</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="*****">
                                        <span class="eye" data-target="#password_confirmation"><i class="fas fa-eye-slash"></i></span>
                                    </div>
                                </div>
                                @if ($setting->recaptcha_status == 'active')
                                    <div class="col-xl-12">
                                        <div class="wsus__single_com mt_20">
                                            <div class="g-recaptcha" data-sitekey="{{ $setting->recaptcha_site_key }}">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-xl-12 mt-2">
                                    <button class="common_btn" type="submit">{{ __('Registration') }}</button>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area mb_15">
                                        @if (enum_exists('App\Enums\SocialiteDriverType'))
                                            @php
                                                $socialiteEnum = 'App\Enums\SocialiteDriverType';
                                                $icons = $socialiteEnum::getIcons();
                                                $case = $socialiteEnum::GOOGLE;
                                                $driverName = $case->value . '_login_status';
                                            @endphp
                                            @if ($setting?->$driverName == 'active')
                                                <ul>
                                                    <li>
                                                        <a href="{{ route('auth.social', $case->value) }}">
                                                            <span>
                                                                <img src="{{ asset($icons[$case->value]) }}"
                                                                    alt="{{ $case->value }}" class="img-fluid w-100">
                                                            </span>
                                                            {{ __('Sign In with Google') }}
                                                        </a>
                                                    </li>
                                                </ul>
                                            @endif
                                        @endif
                                    </div>
                                </div>
                                <p class="go_login">{{ __('Already have Account') }}? <a href="{{ route('login') }}">
                                        {{ __('Log In') }}</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="login_animi_area">
            <ul class="bg_animation">
                <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1800ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1900ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 2000ms"></li>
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
                <li class="wow bounceIn" data-wow-duration=" 1800ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 1900ms"></li>
                <li class="wow bounceIn" data-wow-duration=" 2000ms"></li>
            </ul>
        </div>
    </section>
@endsection
