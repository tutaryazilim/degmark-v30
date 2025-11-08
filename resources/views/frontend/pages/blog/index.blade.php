@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['blog_page']['seo_title'])
@section('meta_description', $seo_setting['blog_page']['seo_description'])


@section('contents')
    <x-frontend.breadcrumb :title="__('Blogs')" />

    <section class="wsus__blog_page pt_75">
        <div class="container">
            <div class="row">
                @forelse ($blogs as $blog)
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__single_blog">
                            <div class="wsus__single_blog_img">
                                <img src="{{ asset($blog?->image) }}" alt="{{ $blog?->title }}" class="img-fluid w-100">
                                <p><span>{{ formattedDate($blog?->created_at) }}</p>
                            </div>
                            <div class="wsus__single_blog_text">
                                <p>{{ __('By') }} <a href="javascript:;">{{ $blog?->admin?->name }}</a></p>
                                <a class="title" href="{{ $blog?->getLink() }}">{{ $blog?->title }}</a>
                                <a class="view_all" href="{{ $blog?->getLink() }}">{{ __('See more') }} <i
                                        class="far fa-long-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-danger">
                        <h2>{{ __('Blog Not Found') }}</h2>
                    </div>
                @endforelse
            </div>
            @if ($blogs->hasPages())
                <div class="row">
                    {{ $blogs->links('frontend.custom_pagination') }}
                </div>
            @endif
        </div>
    </section>
@endsection
