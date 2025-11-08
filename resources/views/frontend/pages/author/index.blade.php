@extends('frontend.layouts.master')

@section('meta_title', __('Seller Profile'))

@section('contents')
    <section class="wsus__profile pt_150">
        <div class="container">
            {{-- start header section --}}
            @include('frontend.pages.author.inc.author_profile_header')
            {{-- end header section --}}
            <div class="row">
                <div class="col-xl-8 col-lg-8 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__profile_overview">
                        @if ($author->about_me != null)
                            <h2>{{ __('About Me') }}</h2>
                            {!! clean($author?->about_me) !!}
                        @endif
                        @if ($author->my_skill != null)
                            <h2>{{ __('My Skills') }} :</h2>
                            {!! clean($author?->my_skill) !!}
                        @endif
                    </div>
                </div>
                @include('frontend.pages.author.inc.sidebar')
            </div>
        </div>
    </section>

@endsection
