@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['home_page']['seo_title'])
@section('meta_description', $seo_setting['home_page']['seo_description'])

@section('contents')
    @if (sectionSettings()?->intro_section)
        @include('frontend.home.three.sections.hero-area')
    @endif
    @if (sectionSettings()?->category_section)
        @include('frontend.home.three.sections.category-area')
    @endif
    @if (sectionSettings()?->recent_product_section)
        @include('frontend.home.three.sections.recent-product-area')
    @endif
    @if (sectionSettings()?->product_section)
        @include('frontend.home.three.sections.product-area')
    @endif
    @if (sectionSettings()?->countdown_section)
        @include('frontend.home.three.sections.counter-area')
    @endif
    @if (sectionSettings()?->why_choose_us_section)
        @include('frontend.home.three.sections.why-choose-us-area')
    @endif
    @if (sectionSettings()?->testimonial_section)
        @include('frontend.home.three.sections.testimonial-area')
    @endif
    @if (sectionSettings()?->mobile_app_section)
        @include('frontend.home.three.sections.mobile-app-area')
    @endif
    @if (sectionSettings()?->special_offer_section)
        @include('frontend.home.three.sections.special-offer-area')
    @endif
    @if (sectionSettings()?->blog_section)
        @include('frontend.home.three.sections.blog-area')
    @endif
@endsection
