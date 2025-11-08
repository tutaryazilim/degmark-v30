@extends('frontend.layouts.master')

@section('meta_title', $seo_setting['product_page']['seo_title'])
@section('meta_description', $seo_setting['product_page']['seo_description'])


@section('contents')
    <x-frontend.breadcrumb :title="__('Products')" />

    <section class="wsus__product_page pt_100"
        style="background: url({{ asset('uploads/website-images/product_page_bg.webp') }});">
        <div class="container">
            <div class="row">
                <div class="col-12 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__product_page_header d-flex flex-wrap">
                        <form id="search_form">
                            <input type="text" name="search" id="search" value="{{ request()->get('keyword') }}"
                                placeholder="{{ __('Search your products') }}...">
                            <button class="common_btn2" type="submit"><i class="far fa-search"></i>
                                {{ __('Search') }}</button>
                        </form>
                        <select class="select_js" id="orderby">
                            <option value="latest" @selected(request('orderby') == 'latest')>{{ __('Sort by latest') }}</option>
                            <option value="oldest" @selected(request('orderby') == 'oldest')>{{ __('Sort by oldest') }}</option>
                            <option value="rating" @selected(request('orderby') == 'rating')>{{ __('Sort by average rating') }}
                            </option>
                            <option value="price" @selected(request('orderby') == 'price')>{{ __('Sort by price: low to high') }}
                            </option>
                            <option value="price-desc" @selected(request('orderby') == 'price-desc')>
                                {{ __('Sort by price: high to low') }}</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 col-xl-3 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__product_sidebar_filter">
                        <h5>{{ __('filter') }}</h5>
                        <span>
                            <i class="fas fa-plus plus"></i>
                            <i class="fas fa-minus minus"></i>
                        </span>
                    </div>

                    <div class="wsus__product_sidebar_area">
                        <div class="wsus__product_sidebar categories mt_25">
                            <h3>{{ __('Categories') }}</h3>
                            <ul>
                                @foreach ($categories as $category)
                                    <li><a href="javascript:;"
                                            onclick="getCatSlug('{{ $category?->slug }}')">{{ $category?->name }}<span>({{ $category?->products_count }})</span>
                                        </a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="wsus__product_sidebar mt_25">
                            <h3>{{ __('Filter Price') }}</h3>

                            <div id="slider-range" class="price-filter-range"></div>
                            <div class="range_price_area d-flex">
                                <p>{{ __('Price') }}: <span>{{ session('currency_icon', '$') }}</span></p>
                                <div class="range_main_price d-flex">
                                    <input type="text" oninput="validity.valid||(value='0');" id="min_price"
                                        class="price-range-field" readonly />
                                    <input type="text" oninput="validity.valid||(value='1000');" id="max_price"
                                        class="price-range-field" readonly />
                                </div>
                            </div>

                            <input type="hidden" id="filter_min_price" name="min_price" value="0">
                            <input type="hidden" id="filter_max_price" name="max_price" value="1000">
                            <input type="hidden" id="get_min_price" value="{{ $min_price }}">
                            <input type="hidden" id="get_max_price" value="{{ $max_price }}">
                            <input type="hidden" id="product_max_price" value="{{ $product_max_price }}">
                            <button class="common_btn2 w-100 mt-3" onclick="priceFilter()"
                                type="submit">{{ __('Filter') }}</button>

                        </div>
                        @if ($setting?->ads_status)
                            <div class="wsus__product_sidebar_offer mt_25">
                                <a href="{{ $setting?->ads_link }}">
                                    <img src="{{ asset($setting?->ads_image) }}" alt="offer" class="img-fluid w-100">
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-8 col-xl-9">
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
                                            <li><span><i class="fas fa-download"></i> {{ $product?->order_items_count }}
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
                            {{ $products->links('frontend.custom_pagination') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <form action="{{ route('products.index') }}" id="productSearchForm">

        @if (request()->has('sorting'))
            <input type="hidden" name="orderby" value="{{ request()->get('orderby') }}" id="search_sorting">
        @else
            <input type="hidden" name="orderby" value="" id="search_sorting">
        @endif

        @if (request()->has('category'))
            <input type="hidden" name="category" value="{{ request()->get('category') }}" id="search_category_slug">
        @else
            <input type="hidden" name="category" value="" id="search_category_slug">
        @endif


        @if (request()->has('min_price'))
            <input type="hidden" name="min_price" value="{{ request()->get('min_price') }}" id="search_min_price">
        @else
            <input type="hidden" name="min_price" value="" id="search_min_price">
        @endif

        @if (request()->has('max_price'))
            <input type="hidden" name="max_price" value="{{ request()->get('max_price') }}" id="search_max_price">
        @else
            <input type="hidden" name="max_price" value="" id="search_max_price">
        @endif

        @if (request()->has('search'))
            <input type="hidden" name="keyword" value="{{ request()->get('keyword') }}" id="keyword">
        @else
            <input type="hidden" name="keyword" value="" id="keyword">
        @endif

    </form>
@endsection
@push('frontend_js')
    <script>
        (function($) {
            "use strict";
            $(document).ready(function() {

                $("#orderby").on("change", function() {
                    $("#search_sorting").val($(this).val());
                    $("#productSearchForm").submit();

                });

                $("#search_form").on("submit", function(e) {
                    e.preventDefault();

                    $("#keyword").val($("#search").val());
                    $("#productSearchForm").submit();
                });
            });
        })(jQuery);

        function getCatSlug(slug) {
            $("#search_category_slug").val(slug);
            $("#productSearchForm").submit();
        }

        function priceFilter() {
            let filter_min_price = $('#filter_min_price').val();
            let filter_max_price = $('#filter_max_price').val();
            $('#search_min_price').val(filter_min_price);
            $('#search_max_price').val(filter_max_price);
            $("#productSearchForm").submit();
        }
    </script>
@endpush
