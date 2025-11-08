@extends('frontend.layouts.master')

@section('meta_title', __('Seller Portfolio'))

@section('contents')
    <section class="wsus__profile pt_150">
        <div class="container">
            {{-- start header section --}}
            @include('frontend.pages.author.inc.author_profile_header')
            {{-- end header section --}}
            <div class="row">
                <div class="col-xl-8 col-lg-8">
                    <div class="wsus__profile_portfolio mt_15">
                        <div class="row">
                            @forelse ($products as $product)
                                <div class="col-xl-6 col-md-6 wow fadeInUp" data-wow-duration="1s">
                                    <div class="wsus__gallery_item">
                                        <div class="wsus__gallery_item_img">
                                            <img src="{{ $product?->getThumbnailLink() }}" alt="gallery"
                                                class="img-fluid w-100">

                                            <p><span>{{ session('currency_icon', '$') }}</span>{{ currency($product?->getRegularPrice(), false) }}
                                            </p>
                                            <ul class="wsus__gallery_item_overlay">
                                                <li><a target="__blank"
                                                        href="{{ $product?->getDemoLink() }}">{{ __('Preview') }}</a></li>
                                                <li><a href="{{ $product?->getLink() }}">{{ __('Buy Now') }}</a></li>
                                            </ul>
                                        </div>
                                        <div class="wsus__gallery_item_text">
                                            <p>{{ __('By') }} <span>{{ html_decode($product?->author?->name) }}</span>
                                                {{ __('In') }} <a class="category" href="javascript:;"
                                                    onclick="getCatSlug('{{ $product?->category?->slug }}')">{{ $product?->category?->name }}</a>
                                            </p>
                                            <a class="title" href="{{ $product?->getLink() }}">{{ $product?->title }}</a>
                                            <ul class="d-flex flex-wrap justify-content-between">
                                                <li><span><i class="fas fa-download"></i>
                                                        {{ $product?->order_items_count }}
                                                        {{ __('Sale') }}</span></li>
                                                <li>
                                                    <p class="product-review">
                                                        @for ($i = 1; $i <= 5; $i++)
                                                            @if ($i <= $product?->reviews_avg_rating)
                                                                <i class="fas fa-star"></i>
                                                            @elseif ($i - 0.5 <= $product?->reviews_avg_rating)
                                                                <i class="fas fa-star-half-alt"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                        <span>({{ $product?->reviews_count }})</span>
                                                    </p>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center text-danger mt-5">
                                    <h2 class="mt-5">{{ __('Product Not Found') }}</h2>
                                </div>
                            @endforelse
                        </div>

                        @if ($products->hasPages())
                            <div class="row">
                                <div class="wsus__pagination mt_50">
                                    <div class="col-12">
                                        {{ $products->links('custom_pagination') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                @include('frontend.pages.author.inc.sidebar')
            </div>
        </div>
    </section>

@endsection
