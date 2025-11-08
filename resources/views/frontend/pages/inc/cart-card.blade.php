@php
    $carts = userAuth()
        ?->carts()
        ->with([
            'product' => function ($query) {
                $query
                    ->select(
                        'id',
                        'user_id',
                        'product_category_id',
                        'title',
                        'slug',
                        'thumbnail',
                        'demo_link',
                        'regular_price',
                        'extended_price',
                    )
                    ->with(['category:id,slug,name,fee_type,regular_buyer_fee,extended_buyer_fee', 'author:id,name'])
                    ->withAvg(
                        [
                            'reviews' => function ($query) {
                                $query->active();
                            },
                        ],
                        'rating',
                    )
                    ->withCount([
                        'reviews' => function ($query) {
                            $query->active();
                        },
                        'order_items' => function ($query) {
                            $query->whereRelation('order', 'payment_status', App\Enums\OrderStatus::COMPLETED);
                        },
                    ]);
            },
        ])
        ->get();
@endphp
@if ($carts->count())
    <div class="row">
        <div class="col-12 wow fadeInUp" data-wow-duration="1s">
            <div class="wsus__cart_table">
                <div class="table-responsive">
                    <table>
                        <tbody>
                            <tr>
                                <th class="img">{{ __('Product') }}</th>
                                <th class="description"></th>
                                <th class="price">{{ __('Price') }}</th>
                                <th class="discount">{{ __('Category') }}</th>
                                <th class="action">{{ __('Action') }}</th>
                            </tr>
                            @foreach ($carts as $cart)
                                <tr>
                                    <td class="img">
                                        <a href="{{ $cart?->product?->getLink() }}">
                                            <img src="{{ $cart?->product?->getThumbnailLink() }}"
                                                alt="{{ $cart?->product?->title }}" class="img-fluid w-100">
                                        </a>
                                    </td>
                                    <td class="description">
                                        <h3>{{ $cart?->product?->title }}</h3>
                                        <p class="rating">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $cart?->product?->reviews_avg_rating)
                                                    <i class="fas fa-star"></i>
                                                @elseif ($i - 0.5 <= $cart?->product?->reviews_avg_rating)
                                                    <i class="fas fa-star-half-alt"></i>
                                                @else
                                                    <i class="far fa-star"></i>
                                                @endif
                                            @endfor
                                            <span>({{ $cart?->product?->reviews_count }})</span>
                                        </p>
                                        <p>
                                            <span>{{ __('By') }}</span>
                                            {{ html_decode($cart?->product?->author?->name) }}
                                            <b class="d-none"></b>
                                            <b>{{ App\Models\ShoppingCart::getPriceTypeLabel($cart?->price_type) }}</b>
                                        </p>
                                    </td>
                                    <td class="price">
                                        <p>{{ $cart?->price_type == App\Models\ShoppingCart::PRICE_TYPE_REGULAR ? currency($cart?->product?->getRegularPrice()) : currency($cart?->product?->getExtendedPrice()) }}
                                        </p>
                                    </td>
                                    <td class="discount">
                                        <p>{{ $cart?->product?->category?->name }}</p>
                                    </td>
                                    <td class="action">
                                        <a href="javascript:;" data-slug="{{ $cart?->product?->slug }}"
                                            class="remove_from_cart_button"><i class="far fa-times"></i></a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="row justify-content-between mt_50">
        <div class="col-xl-5 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
            <form class="wsus__cart_coupone">
                <input type="text" id="coupon_name" placeholder="{{ __('Discount Code') }}">
                <button class="common_btn apply_coupon_btn" type="button">{{ __('Apply') }}</button>
            </form>
        </div>
        <div class="col-xl-4 col-lg-5 wow fadeInRight" data-wow-duration="1s">
            <div class="wsus__cart_price_list">
                <div class="list_item">
                    <p class="subtotal">{{ __('Sub Total') }} <span>{{ currency(totalAmount()?->subtotal) }}</span>
                    </p>
                    <p class="discount">{{ __('Discount') }} <span>(-){{ currency(totalAmount()?->discount) }}</span>
                    </p>
                    <p class="total">{{ __('Total') }} <span>{{ currency(totalAmount()?->total) }}</span></p>
                    <a class="common_btn" href="{{ route('checkout') }}">{{ __('Proceed to Checkout') }}</a>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="row">
        <div class="col-xl-5 col-sm-10 col-md-8 col-lg-7 m-auto wow fadeInUp" data-wow-duration="1s">
            <div class="wsus__cart_empty_text">
                <div class="img">
                    <img src="{{ asset('uploads/website-images/empty_cart.webp') }}"
                        alt="{{ __('Your cart is empty') }}" class="img-fluid w-100">
                </div>
                <h3>{{ __('Your cart is empty') }}</h3>
                <a class="common_btn2" href="{{ route('products.index') }}">{{ __('Continue to Shopping') }}</a>
            </div>
        </div>
    </div>
@endif
