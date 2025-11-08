@extends('frontend.layouts.master')

@section('meta_title', $product?->title)
@section('meta_description', $product?->title)

@push('custom_meta')
    <meta property="og:title" content="{{ $product?->title }}" />
    <meta property="og:description" content="{{ $product?->title }}" />
    <meta property="og:image" content="{{ $product?->getThumbnailLink() }}" />
    <meta property="og:URL" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
@endpush


@section('contents')
    <x-frontend.breadcrumb :title="$product?->title" />

    <section class="wsus__product_details pt_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__product_details_slider">
                        <div class="row pro_det_slider">
                            <div class="col-12">
                                @if ($product?->isPreviewFileTypeVideo())
                                    <div class="wsus__product_details_video">
                                        <video class="preview" width="100%" height="100%" controls
                                            controlsList="nodownload" poster="{{ $product?->getThumbnailLink() }}">
                                            <source src="{{ $product?->getPreviewVideoLink() }}" type="video/mp4">
                                        </video>
                                    </div>
                                @elseif($product?->isPreviewFileTypeAudio())
                                    <div class="wsus__product_details_audio">
                                        <audio controls>
                                            <source src="{{ $product?->getPreviewAudioLink() }}" type="audio/mpeg">
                                        </audio>
                                    </div>
                                @else
                                    <div class="wsus__product_details_slider_item">
                                        <img src="{{ $product?->getPreviewImageLink() }}" alt="{{ $product?->title }}"
                                            class="img-fluid w-100">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="wsus__product_details_text">
                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                    aria-selected="true"><i class="fal fa-layer-group"></i>
                                    {{ __('Description') }}</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-profile" type="button" role="tab"
                                    aria-controls="pills-profile" aria-selected="false"><i class="far fa-comments"></i>
                                    {{ __('Comments') }} ({{ $product?->comments_count }})</button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                    data-bs-target="#pills-contact" type="button" role="tab"
                                    aria-controls="pills-contact" aria-selected="false"><i class="far fa-star"></i>
                                    {{ __('Review') }} ({{ $product?->reviews_count }})</button>
                            </li>
                            <li class="nav-item">
                                <a href="javascript:;" class="text-secondary add_wishlist"
                                    data-slug="{{ $product?->slug }}"><i
                                        class="{{ $product?->favorited_by_client ? 'fas' : 'far' }} fa-heart"></i>
                                    {{ __('Add Wishlist') }}</a>
                            </li>
                        </ul>
                        <div class="tab-content" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                aria-labelledby="pills-home-tab" tabindex="0">
                                <div class="wsus__pro_description">
                                    {!! clean(html_decode($product?->description)) !!}
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                aria-labelledby="pills-profile-tab" tabindex="0">
                                <div class="wsus__pro_det_comment mt_50">
                                    @forelse ($product_comments as $productComment)
                                        <div class="wsus__single_comment">
                                            <p class="comment_date">
                                                {{ formattedTime($productComment->created_at) }}
                                                {{ __('At') }}
                                                {{ formattedDate($productComment->created_at) }}
                                            </p>
                                            <p class="comment_des">
                                                {!! html_decode($productComment?->comment) !!}
                                            </p>
                                            <div class="comment_footer d-flex flex-wrap mt-4">
                                                <div class="img">
                                                    <img src="{{ !empty($productComment?->user?->image) ? asset($productComment?->user?->image) : asset($setting?->default_avatar) }}"
                                                        alt="{{ html_decode($productComment?->user?->name) }}"
                                                        class="img-fluid w-100">
                                                </div>

                                                <div class="text">
                                                    <h3>{{ html_decode($productComment?->user?->name) }}</h3>
                                                    <p>{{ html_decode($productComment?->user?->address) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                    <div class="col-12 text-center text-danger mt-5">
                                        <h2 class="mt-5">{{ __("This product hasn't received any comments yet.") }}</h2>
                                    </div>
                                    @endforelse

                                    @if ($product_comments->hasPages())
                                        <div class="wsus__pagination mt_50">
                                            <div class="col-12">
                                                {{ $product_comments->links('custom_pagination') }}
                                            </div>
                                        </div>
                                    @endif
                                    @auth('web')
                                        <form action="{{ route('product-comment') }}" class="wsus__comment_input_area mt_60"
                                            method="POST">
                                            @csrf
                                            <h3>{{ __('Leave a Comment') }}</h3>
                                            <div class="row">
                                                <div class="col-xl-12">
                                                    <div class="wsus__comment_single_input">
                                                        <label>{{ __('Comment') }}*</label>
                                                        <input type="hidden" name="product_id" value="{{ $product?->id }}">
                                                        <textarea rows="7" name="comment" placeholder="{{ __('Type here') }}.."></textarea>
                                                        @if ($setting?->recaptcha_status == 'active')
                                                            <div class="g-recaptcha mt-2"
                                                                data-sitekey="{{ $setting?->recaptcha_site_key }}"></div>
                                                        @endif
                                                        <button class="common_btn2"
                                                            type="submit">{{ __('Submit Comment') }}</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    @endauth
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                aria-labelledby="pills-contact-tab" tabindex="0">
                                <div class="wsus__pro_det_review mt_50">
                                    @forelse ($product_reviews as $productReview)
                                        <div class="wsus__single_comment">
                                            <p class="comment_date user-product-review">
                                                <span>
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $productReview?->rating)
                                                            <i class="fas fa-star"></i>
                                                        @elseif ($i - 0.5 <= $productReview?->rating)
                                                            <i class="fas fa-star-half-alt"></i>
                                                        @else
                                                            <i class="far fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </span>
                                                {{ formattedTime($productReview?->created_at) }}
                                                {{ __('At') }}
                                                {{ formattedDate($productReview?->created_at) }}
                                            </p>
                                            <p class="comment_des">{{ html_decode($productReview?->review) }}</p>
                                            <div class="comment_footer d-flex flex-wrap">
                                                <div class="img">
                                                    <img src="{{ !empty($productReview?->user?->image) ? asset($productReview?->user?->image) : asset($setting?->default_avatar) }}"
                                                        alt="{{ html_decode($productReview?->user?->name) }}"
                                                        class="img-fluid w-100">
                                                </div>

                                                <div class="text">
                                                    <h3>{{ html_decode($productReview?->user?->name) }}</h3>
                                                    <p>{{ html_decode($productReview?->user?->address) }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12 text-center text-danger mt-5">
                                            <h2 class="mt-5">{{ __("This product hasn't received any reviews yet.") }}</h2>
                                        </div>
                                    @endforelse

                                    @if ($product_reviews->hasPages())
                                        <div class="wsus__pagination mt_50">
                                            <div class="col-12">
                                                {{ $product_reviews->links('custom_pagination') }}
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5">
                    <div class="wsus__sidebar pl_30 xs_pl_0" id="sticky_sidebar">
                        <div class="wsus__sidebar_licence">
                            <div class="select_licance">
                                <select class="select_js" name="price_type" id="price_type">
                                    @foreach (App\Models\ShoppingCart::getPriceTypes() as $key => $value)
                                        <option value="{{ $key }}">{{ $value }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <h2 class="" id="reg_price"><span>{{ session('currency_icon', '$') }}</span> <strong
                                    id="regular_price">{{ currency($product?->getRegularPrice(), false) }}</strong></h2>
                            <h2 class="d-none" id="ext_price"><span>{{ session('currency_icon', '$') }}</span> <strong
                                    id="extend_price">{{ currency($product?->getExtendedPrice(), false) }}</strong></h2>
                            <ul class="feature" id="regular_content">
                                {!! $product?->category?->regular_content !!}
                            </ul>
                            <ul class="feature d-none" id="extend_content">
                                {!! $product?->category?->extend_content !!}
                            </ul>
                            <a class="live mt-3" target="__blank"
                                href="{{ $product?->getDemoLink() }}">{{ __('Live Preview') }}</a>

                            @if (in_array(userAuth()?->id, $order_user_id_list))
                                <a class="common_btn"
                                    href="{{ route('download.product', $product?->slug) }}">{{ __('Download') }}</a>
                            @else
                                <a class="common_btn add-to-cart-btn" href="javascript:;"
                                    data-slug="{{ $product?->slug }}">{{ __('Add to cart') }}</a>
                            @endif

                        </div>

                        <div class="wsus__sidebar_buy_info mt_30">
                            <h3>{{ __('Buying Info') }}</h3>
                            <ul class="info">
                                <li>
                                    <p><i class="fal fa-cart-plus"></i> {{ __('Total Sale') }}</p>
                                    <span>{{ $product?->order_items_count }}</span>
                                </li>

                                <li>
                                    <p><i class="far fa-comments"></i> {{ __('Comments') }}</p>
                                    <span>{{ $product?->comments_count }}</span>
                                </li>
                                <li>
                                    <p><i class="far fa-star"></i> {{ __('Item Rating') }}</p>
                                    <span><i class="fas fa-star"></i> ({{ $product?->reviews_count }})</span>
                                </li>
                            </ul>
                        </div>

                        <div class="wsus__sidebar_pro_info mt_30">
                            <h3>{{ __('Product Info') }}</h3>
                            <ul>
                                <li><span>{{ __('Released') }}</span> {{ formattedDate($product?->created_at) }}</li>
                                <li><span>{{ __('Updated') }}</span> {{ formattedDate($product?->updated_at) }}</li>
                                <li><span>{{ __('File Type') }}</span> {{ $product?->category?->name }}</li>
                                @if ($product?->options && count($product?->options) > 0)
                                    @foreach ($product?->options as $key => $option)
                                        @php
                                            $decodedOption =
                                                is_string($option) && str_starts_with($option, '[')
                                                    ? json_decode($option, true)
                                                    : $option;
                                        @endphp
                                        <li class="text-end"><span class="text-start">{{ $key }}</span>
                                            @if (is_array($decodedOption))
                                                @foreach ($decodedOption as $subOption)
                                                    {{ $subOption }}{{ !$loop->last ? ', ' : '' }}
                                                @endforeach
                                            @else
                                                {{ $decodedOption }}
                                            @endif
                                        </li>
                                    @endforeach
                                @endif
                                <li><span>{{ __('Tags') }}</span>
                                    @php
                                        $tags = json_decode($product?->tags, true);
                                        $tagLinks = array_map(function ($tag) {
                                            return '<a href="' .
                                                route('products.index') .
                                                '?tag=' .
                                                html_decode($tag['value']) .
                                                '">' .
                                                $tag['value'] .
                                                '</a>';
                                        }, $tags);
                                        $tagString = join(', ', $tagLinks);
                                    @endphp
                                    <p>
                                        {!! $tagString !!}
                                    </p>
                                </li>
                            </ul>
                        </div>
                        @if (isMultiVendor())
                            <div class="wsus__sidebar_author_info mt_30">
                                <h3>{{ __('Author Profile') }}</h3>
                                <div class="wsus__sidebar_author_text d-flex justify-content-center align-items-center">
                                    <div class="img">
                                        <img src="{{ !empty($product?->author?->image) ? asset($product?->author?->image) : asset($setting?->default_avatar) }}"alt="{{ $product?->author?->name }}"
                                            class="img-fluid w-100">
                                    </div>
                                    <div class="text">
                                        <h4>
                                            {{ html_decode($product?->author?->name) }}
                                        </h4>
                                        <p>{{ __('Member Since') }} -
                                            {{ formattedDate($product?->author?->created_at) }}</p>
                                    </div>
                                </div>
                                <ul class="d-flex flex-wrap justify-content-center">
                                    <li><a class="common_btn view_profile"
                                            href="{{ route('author-profile', $product?->author?->username) }}">{{ __('View Profile') }}</a>
                                    </li>
                                    @auth('web')
                                        @if ($product?->author?->id != userAuth()->id)
                                            <li><a class="common_btn" href="javascript:;" data-bs-toggle="modal"
                                                    data-bs-target="#messageModal">{{ __('Send Message') }}</a></li>
                                        @endif
                                    @else
                                        <li><a class="common_btn login_required_btn"
                                                href="javascript:;">{{ __('Send Message') }}</a></li>
                                    @endauth

                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wsus__related_product mt_100 pt_95 pb_245">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__section_heading mb_15">
                        <h5>{{ __('Save time withd software') }}.</h5>
                        <h2>{{ __('Related Products') }}.</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                @forelse ($related_products as $related_product)
                    <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                        <div class="wsus__gallery_item">
                            <div class="wsus__gallery_item_img">
                                <img src="{{ $related_product?->getThumbnailLink() }}" alt="gallery"
                                    class="img-fluid w-100">
                                <p><span>{{ session('currency_icon', '$') }}</span>{{ currency($related_product?->getRegularPrice(), false) }}
                                </p>
                                <ul class="wsus__gallery_item_overlay">
                                    <li><a href="{{ $related_product?->getDemoLink() }}">{{ __('Preview') }}</a></li>
                                    <li><a href="{{ $related_product?->getLink() }}">{{ __('Buy Now') }}</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="wsus__gallery_item_text">
                                <p>{{ __('By') }} <span>
                                        {{ html_decode($related_product?->author?->name) }}
                                    </span> {{ __('In') }} <a class="category"
                                        href="{{ route('products.index', ['category' => $related_product?->category?->slug]) }}">{{ $related_product?->category?->name }}</a>
                                </p>
                                <a class="title"
                                    href="{{ $related_product?->getLink() }}">{{ html_decode($related_product?->title) }}</a>
                                <ul class="d-flex flex-wrap justify-content-between">
                                    <li><span><i class="fas fa-download"></i> {{ $related_product?->order_items_count }}
                                            {{ __('Sale') }}</span></li>
                                    <li>
                                        <p class="product-review">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $related_product?->reviews_avg_rating)
                                                    <i class="fas fa-star"></i>
                                                @elseif ($i - 0.5 <= $related_product?->reviews_avg_rating)
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                            <span>({{ $related_product?->reviews_count }})</span>
                                        </p>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-danger mt-5">
                        <h2 class="mt-5">{{ __('Related product Not Found') }}</h2>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- message modal --}}
    <div class="wsus__edit_modal">
        <div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="exampleModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">{{ __('Contact Author') }}</h1>
                    </div>
                    <div class="modal-body">
                        <div class="wsus__profile_settings">
                            <form id="contact_author_form" action="{{ route('contact-with-author') }}" method="POST">
                                @csrf
                                <div class="row">
                                    <div class="wsus__profile_form_item">
                                        <input type="hidden" name="email" value="{{ $product?->author?->email }}">

                                        <label>{{ __('Subject') }}*</label>
                                        <input type="text" name="subject" class="form-control mb-2">

                                        <label>{{ __('Message') }}*</label>
                                        <textarea class="form-control" name="message" id="" cols="30" rows="10"></textarea>
                                    </div>
                                    @if ($setting?->recaptcha_status == 'active')
                                        <div class="col-xl-12">
                                            <div class="wsus__single_com mt_20 blog_comment_recaptcha">
                                                <div class="g-recaptcha"
                                                    data-sitekey="{{ $setting?->recaptcha_site_key }}"></div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-xl-12 mt-2">
                                        <ul class="d-flex flex-wrap">
                                            <li><button type="button" class="cancel" id="cancelBtn"
                                                    data-bs-dismiss="modal">{{ __('cancel') }}</button></li>
                                            <li>
                                                <button type="submit"
                                                    class="common_btn">{{ __('Send Message') }}</button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('frontend_js')
    <script>
        var extendType = @json(App\Models\ShoppingCart::PRICE_TYPE_EXTENDED);
        (function($) {
            "use strict";
            $(document).ready(function() {
                $('.login_required_btn').on('click', function() {
                    toastr.error("{{ __('Please login your account') }}");
                })

                $("#price_type").on("change", function() {
                    let price_type = $(this).val();
                    if (price_type == extendType) {
                        $('#reg_price').addClass('d-none');
                        $('#ext_price').removeClass('d-none');
                        $('#extend_content').removeClass('d-none');
                        $('#regular_content').addClass('d-none');
                    } else {
                        $('#reg_price').removeClass('d-none');
                        $('#ext_price').addClass('d-none');
                        $('#regular_content').removeClass('d-none');
                        $('#extend_content').addClass('d-none');
                    }
                });

                $(document).on("click", ".add-to-cart-btn", function(e) {
                    e.preventDefault();
                    const slug = $(this).data("slug");
                    const price_type = $("#price_type").val();
                    const button = $(this);
                    const previousBtnContent = $(this).html();

                    $.ajax({
                        url: `${base_url}/add-to-cart/${slug}`,
                        type: "POST",
                        data: {
                            price_type: price_type
                        },
                        dataType: "json",
                        success: (response) => {
                            if (response.success) {
                                $("#cartQty").html(response.count);
                                toastr.success(response.message);
                            } else {
                                toastr.warning(response.message);
                            }
                        },
                        beforeSend: function() {
                            button.html('<i class="fas fa-spinner fa-spin"></i>').attr(
                                "disabled", true);
                        },
                        error: (data) => {
                            if (data.status === 401) {
                                window.location.href = @json(route('login'));
                            } else {
                                const errorMessage = data.responseJSON?.message ||
                                    basic_error_message;
                                toastr.error(errorMessage);
                            }
                        },
                        complete: function() {
                            button.html(previousBtnContent).removeAttr("disabled");
                        },
                    });
                });
            });
        })(jQuery);
    </script>
@endpush
