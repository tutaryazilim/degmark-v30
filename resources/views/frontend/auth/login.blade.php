@extends('frontend.layouts.master')
@section('meta_title', __('Sign In') . ' || ' . $setting?->app_name)

@section('contents')
    <!--=============================
            LOGIN PAGE START
        ==============================-->
    <section class="wsus__login pt_180 pb_205">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-md-10 col-lg-7 m-auto wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__login_area">
                        <h2>{{ __('Log In') }}</h2>
                        <form action="{{ route('user-login') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Email Address') }}*</label>
                                        @if ('demo' == strtolower(config('app.app_mode')))
                                            <input type="email" name="email" placeholder="{{ __('Email Address') }}"
                                                value="user@gmail.com">
                                        @else
                                            <input type="email" name="email" placeholder="{{ __('Email Address') }}">
                                        @endif
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Password') }}*</label>
                                        @if ('demo' == strtolower(config('app.app_mode')))
                                            <input type="password" name="password" id="passowrd_input"
                                                placeholder="{{ __('Password') }}" value="1234">
                                        @else
                                            <input type="password" name="password" id="passowrd_input"
                                                placeholder="{{ __('Password') }}">
                                        @endif
                                        <span class="eye" data-target="#passowrd_input" id="show_password"><i class="fas fa-eye-slash"></i></span>
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" value=""
                                                id="flexCheckDefault" name="remember">
                                            <label class="form-check-label" for="flexCheckDefault">
                                                {{ __('Remember Me') }}
                                            </label>
                                            <a href="{{ route('password.request') }}">{{ __('Forgot Password?') }}</a>
                                        </div>
                                    </div>
                                </div>
                                @if ($setting?->recaptcha_status == 'active')
                                    <div class="col-xl-12">
                                        <div class="wsus__single_com mt_20">
                                            <div class="g-recaptcha" data-sitekey="{{ $setting?->recaptcha_site_key }}">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-xl-12 mt-2">
                                    <button class="common_btn" type="submit">{{ __('Log In') }}</button>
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
                                <p class="go_login">{{ __('Do not have an Account') }}? <a
                                        href="{{ route('register') }}"> {{ __('Create account') }}</a></p>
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
    <!--=============================
            LOGIN PAGE END
        ==============================-->




@endsection

@section('frontend_js')
    <script>
        let password_show = false;
        (function($) {
            "use strict";
            $(document).ready(function() {
                $("#show_password").on("click", function() {
                    password_show = !password_show;
                    if (password_show) {
                        $(this).html('<i class="fas fa-eye"></i>')

                        $('#passowrd_input').prop('type', 'text');

                    } else {
                        $(this).html('<i class="fas fa-eye-slash"></i>')
                        $('#passowrd_input').prop('type', 'password');
                    }
                })
            });
        })(jQuery);
    </script>
@endsection
