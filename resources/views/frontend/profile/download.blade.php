<x-frontend.dashboard-master-layout :title="__('Download')">
    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Download') }}</h5>
                <p>{{ __('Download your purchased digital products securely and conveniently.') }}</p>
            </div>
        </div>

        <div class="wsus__dash_download">
            <div class="wsus__profile_download">
                @forelse ($order_items as $order_item)
                    <div class="wsus__download_item wow fadeInUp" data-wow-duration="1s"
                        style="visibility: visible; animation-duration: 1s; animation-name: fadeInUp;">
                        <div class="wsus__download_item_left">
                            <div class="img">
                                <img src="{{ $order_item?->product?->getThumbnailLink() }}"
                                    alt="{{ $order_item?->product?->title }}" class="img-fluid w-100">

                                <a href="{{ $order_item?->product?->getLink() }}">
                                    <img src="{{ $order_item?->product?->getThumbnailLink() }}"
                                        alt="{{ $order_item?->product?->title }}" class="img-fluid w-100">
                                </a>
                            </div>
                            <div class="text">
                                <a
                                    href="{{ $order_item?->product?->getLink() }}">{{ $order_item?->product?->title }}</a>
                                <p class="description">
                                    <span>{{ __('By') }}</span>
                                    {{ html_decode($order_item?->product?->author?->name) }}
                                    <b class="d-none"></b>
                                    <b>{{ $order_item?->product?->category?->name }}</b>
                                </p>
                                <h4>{{ currency($order_item?->product?->getRegularPrice())}}
                                </h4>
                            </div>
                        </div>
                        <div class="wsus__download_item_right">
                            <a class="common_btn"
                                href="{{ route('download.product', $order_item?->product?->slug) }}">{{ __('Download File') }}</a>
                            @if (isset($order_item?->product['reviews'][0]['rating']))
                                @php
                                    $rating = $order_item?->product['reviews'][0]['rating'];
                                @endphp
                                <p data-bs-toggle="modal" class="rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $rating)
                                            <i class="fas fa-star"></i>
                                        @elseif ($i - 0.5 <= $rating)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </p>
                            @else
                                <p class="rating-btn" data-bs-toggle="modal" data-bs-target="#ratingModal"
                                    data-url="{{ route('product-review', $order_item?->product?->slug) }}">
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                    <i class="fas fa-star" aria-hidden="true"></i>
                                </p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="wsus__profile_download_empty mt_40">
                        <div class="img">
                            <img src="{{ asset('uploads/website-images/empty_download.png') }}"
                                alt="{{ __('Your download is empty') }}" class="img-fluid w-100">
                        </div>
                        <h3>{{ __('Your download is empty') }}</h3>
                        <a class="common_btn2"
                            href="{{ route('products.index') }}">{{ __('Continue to Shopping') }}</a>
                    </div>
                @endforelse


                <div class="wsus__rating_moadl_area">
                    <div class="modal fade" id="ratingModal" tabindex="-1" aria-labelledby="exampleModalLabel2"
                        aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h1 class="modal-title fs-5" id="exampleModalLabel2">
                                        {{ __('Review this Item') }}</h1>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p>{{ __('Your Rating') }}</p>
                                    <p class="rating1">
                                        <i class="far fa-star text-dark s1"></i>
                                        <i class="far fa-star text-dark s2"></i>
                                        <i class="far fa-star text-dark s3"></i>
                                        <i class="far fa-star text-dark s4"></i>
                                        <i class="far fa-star text-dark s5"></i>
                                    </p>
                                    <form id="reviewForm" action="" method="POST">
                                        @csrf
                                        <label>{{ __('Comment') }}*</label>
                                        <input id="star" type="hidden" class="star" name="rating"
                                            value="">
                                        <textarea rows="7" name="review" placeholder="{{__('Type your message here')}}"></textarea>
                                        @if ($setting?->recaptcha_status == 'active')
                                            <div class="col-xl-12">
                                                <div class="wsus__single_com mt_20">
                                                    <div class="g-recaptcha"
                                                        data-sitekey="{{ $setting?->recaptcha_site_key }}">
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <button type="submit" class="common_btn"
                                            type="submit">{{ __('Save Review') }}</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($order_items->hasPages())
        <div class="row">
            <div class="col-12">
                {{ $order_items->links('frontend.custom_pagination') }}
            </div>
        </div>
    @endif
    @push('frontend_js')
        <script>
            $(document).ready(function() {
                'use strict';
                $('.rating1 i').on('click', function() {
                    let rating = $(this).index() + 1;
                    $('.rating1 i').removeClass('fas fa-star text-warning').addClass('far fa-star text-dark');
                    $('.rating1 i:lt(' + rating + ')').removeClass('far fa-star text-dark').addClass(
                        'fas fa-star text-warning');
                    $('#star').val(rating);
                });
                $('.rating-btn').on('click', function() {
                    var url = $(this).data('url');
                    $('#reviewForm').attr('action', url);
                });
            });
        </script>
    @endpush
</x-frontend.dashboard-master-layout>
