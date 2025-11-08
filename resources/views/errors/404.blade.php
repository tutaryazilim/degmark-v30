@php
    $error_page = Modules\PageBuilder\app\Models\ErrorPage::select('id','image')->with('translation:error_page_id,title,button_text')->first();
@endphp

@extends('frontend.layouts.master')

@section('meta_title', $error_page?->title)

@section('contents')
    <section class="wsus__error mt_205">
        <div class="container">
            <div class="row">
                <div class="col-xxl-6 col-md-8 col-lg-7 m-auto wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus_error_text text-center">
                        <div class="wsus_error_img">
                            <img src="{{ asset($error_page?->image) }}" alt="error" class="img-fluid w-100">
                        </div>
                        <h2>{{ $error_page?->title}}</h2>
                        <a class="common_btn2" href="{{ route('home') }}">{{ $error_page?->button_text}}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
