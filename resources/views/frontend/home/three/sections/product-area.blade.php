<section class="wsus__galley pt_95 pb_100" style="background: url( {{ asset('frontend') }}/images/gallery_bg.png);">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-8 m-auto wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__section_heading mb_25">
                    <h5>{{ __('Save time with pre-installed software.') }}</h5>
                    <h2>{{ __('Themes and Templates for every Budget & every Project.') }}</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @forelse ($products as $product)
                <div class="col-xl-3 col-sm-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__gallery_item">
                        <div class="wsus__gallery_item_img">
                            <img src="{{ $product?->getThumbnailLink() }}" alt="gallery" class="img-fluid w-100">

                            <p><span>{{ session('currency_icon', '$') }}</span>{{ currency($product?->getRegularPrice(), false) }}
                            </p>
                            <ul class="wsus__gallery_item_overlay">
                                <li><a target="__blank" href="{{ $product?->getDemoLink() }}">{{ __('Preview') }}</a>
                                </li>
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
                <div class="col-12 text-center text-danger">
                    <h2>{{ __('Product Not Found') }}</h2>
                </div>
            @endforelse
            <div class="col-12 mt_40 text-center">
                <a class="common_btn" href="{{ route('products.index') }}">{{ __('View All') }}</a>
            </div>
        </div>
    </div>
</section>
