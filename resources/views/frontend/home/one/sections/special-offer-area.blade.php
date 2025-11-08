<section class="wsus__offer" style="background: url( {{asset($special_offer?->global_content?->background_image)}});">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-5 col-md-5 wow fadeInLeft" data-wow-duration="1s">
                <div class="wsus__offer_text">
                    <p>{{ $special_offer?->content?->title_one }}</p>
                    <h2>{{ $special_offer?->content?->title_two }}</h2>
                    <a target="_blank" class="common_btn" href="{{ $special_offer?->global_content?->link }}">{{__('Go to Offer page')}}</a>
                </div>
            </div>
            <div class="col-xl-5 col-md-5 wow bounceIn" data-wow-duration="1s">
                <div class="wsus__offer_img">
                    <img src="{{ asset($special_offer?->global_content?->foreground_image_one) }}" alt="offer" class="img-fluid w-100">
                </div>
            </div>
        </div>
    </div>
</section>