@php
    $order_item = Modules\Order\app\Models\OrderItem::whereHas('product', function ($q) use ($author) {
        $q->where('user_id', $author->id);
    })->whereRelation('order','payment_status',App\Enums\OrderStatus::COMPLETED)->count();
    $total_product = Modules\Product\app\Models\Product::where('user_id', $author->id)->approved()->get()->count();
    $total_review = Modules\Product\app\Models\ProductReview::whereHas('product', function ($q) use ($author) {
        $q->where('user_id', $author->id);
    })
        ->active()
        ->count();
@endphp
<div class="col-xl-4 col-lg-4 wow fadeInRight" data-wow-duration="1s">
    <div class="wsus__profile_sidebar">
        @if ($setting->vendor_type == 'multi')
            <div class="wsus__profile_sedebar_item wsus__sidebar_buy_info mt_30">
                <h3>{{ __('Selling Info') }}</h3>
                <ul class="info">
                    <li>
                        <p><i class="fal fa-cart-plus"></i> {{ __('Total Sale') }}</p>
                        <span>{{ $order_item }}</span>
                    </li>
                    <li>
                        <p><i class="far fa-box"></i> {{ __('Item') }}</p>
                        <span>{{ $total_product }}</span>
                    </li>
                    <li>
                        <p><i class="fas fa-star"></i> {{ __('Item Rating') }}</p>
                        <span><i class="fas fa-star"></i> ({{ $total_review }})</span>
                    </li>
                </ul>
            </div>
        @endif
        <div class="wsus__profile_sedebar_item wsus__sidebar_pro_info mt_30">
            <h3>{{ __('Personal Info') }}</h3>
            <ul>
                <li><span>{{ __('Country') }}</span> {{ $author?->country?->name }}</li>
                <li><span>{{ __('City') }}</span> {{ $author?->city?->name }}</li>
                <li><span>{{ __('Member Since') }}</span> {{ formattedDate($author?->created_at) }}</li>
            </ul>
        </div>
        @if ($author->id != userAuth()?->id)
            <div class="wsus__profile_sedebar_item profile_sedebar_contact mt_30">
                <h2>{{ __('Contact Author') }}</h2>
                <form action="{{ route('contact-with-author') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" value="{{ $author?->email }}">

                    <label>{{ __('Subject') }}*</label>
                    <input type="text" name="subject" class="form-control mb-2">

                    <label>{{ __('Message') }}*</label>
                    <textarea class="form-control" name="message" id="" cols="10" rows="4"></textarea>
                    @if ($setting?->recaptcha_status == 'active')
                        <div class="col-xl-12">
                            <div class="wsus__single_com mt_20 blog_comment_recaptcha">
                                <div class="g-recaptcha" data-sitekey="{{ $setting?->recaptcha_site_key }}"></div>
                            </div>
                        </div>
                    @endif
                    <button type="submit" class="common_btn mt-2">{{ __('Send Message') }}</button>
                </form>
            </div>
        @endif
        <div class="wsus__profile_sedebar_item profile_sedebar_social mt_30">
            <h2>{{ __('Social Profile') }}</h2>
            <ul class="d-flex flex-wrap">
                <li>
                    <a href="{{ $author?->facebook }}">
                        <img src="{{ asset('uploads/website-images/Facebook.png') }}" alt="icon"
                            class="img-fluid w-100">
                    </a>
                </li>
                <li>
                    <a href="{{ $author?->pinterest }}">
                        <img src="{{ asset('uploads/website-images/Pinterest.png') }}" alt="icon"
                            class="img-fluid w-100">
                    </a>
                </li>
                <li>
                    <a href="{{ $author?->linkedIn }}">
                        <img src="{{ asset('uploads/website-images/LinkedIn.png') }}" alt="icon"
                            class="img-fluid w-100">
                    </a>
                </li>
                <li>
                    <a href="{{ $author?->dribbble }}">
                        <img src="{{ asset('uploads/website-images/Dribbble.png') }}" alt="icon"
                            class="img-fluid w-100">
                    </a>
                </li>
                <li>
                    <a href="{{ $author?->twitter }}">
                        <img src="{{ asset('uploads/website-images/Twitter.png') }}" alt="icon"
                            class="img-fluid w-100">
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>
