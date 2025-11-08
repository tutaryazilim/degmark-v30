@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['home_page']['seo_title'])
@section('meta_description', $seo_setting['home_page']['seo_description'])

@section('contents')
    @if (sectionSettings()?->intro_section)
        @include('frontend.home.one.sections.hero-area')
    @endif
    @if (sectionSettings()?->category_section)
        @include('frontend.home.one.sections.category-area')
    @endif
    @if (sectionSettings()?->product_section)
        @include('frontend.home.one.sections.product-area')
    @endif
    @if (sectionSettings()?->special_offer_section)
        @include('frontend.home.one.sections.special-offer-area')
    @endif
    @if (sectionSettings()?->recent_product_section)
        @include('frontend.home.one.sections.recent-product-area')
    @endif
    @if (sectionSettings()?->why_choose_us_section)
        @include('frontend.home.one.sections.why-choose-us-area')
    @endif
    @if (sectionSettings()?->testimonial_section)
        @include('frontend.home.one.sections.testimonial-area')
    @endif
    @if (sectionSettings()?->our_partner_section)
        @include('frontend.home.one.sections.our-partner-area')
    @endif
    @if (sectionSettings()?->mobile_app_section)
        @include('frontend.home.one.sections.mobile-app-area')
    @endif
    @if (sectionSettings()?->blog_section)
        @include('frontend.home.one.sections.blog-area')
    @endif
@endsection
