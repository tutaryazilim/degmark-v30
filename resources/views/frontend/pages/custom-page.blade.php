@extends('frontend.layouts.master')

@section('meta_title', $customPage?->title . ' || ' . $setting->app_name)

@section('contents')
    <x-frontend.breadcrumb :title="$customPage?->title" />

    <section class="wsus__terms_condition pt_45">
        <div class="container">
            <div class="row">
                <div class="col-12 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__terms_condition_text">
                        {!! clean($customPage?->description) !!}
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
