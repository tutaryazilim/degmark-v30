<section class="wsus__offer wsus__offer_2 pt_90 pb_90" style="background: url({{asset($special_offer?->global_content?->background_image)}});">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__offer_text text-center">
                    <h2><span>{{ $special_offer?->content?->title_one }}</span> {{ $special_offer?->content?->title_two }}</h2>
                    <a class="common_btn" href="{{ $special_offer?->global_content?->link }}">{{__('Go to Offer page')}}</a>
                </div>
            </div>
        </div>
    </div>
</section>