<section class="wsus__why_choose wsus__why_choose_2 pt_95 pb_100"
        style="background: url({{asset($why_choose_us?->global_content?->background_image)}});">
        <div class="container">
            <div class="row">
                <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__section_heading mb_25">
                        <h5>{{ $why_choose_us?->content?->title_one }}</h5>
                    <h2>{{ $why_choose_us?->content?->title_two }}</h2>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__why_choose_item">
                        <div class="img">
                            <img src="{{ asset($why_choose_us?->global_content?->item_image_one) }}" alt="{{ $why_choose_us?->content?->item_one_title }}" class="img-fluid w-100">
                        </div>
                        <h4>{{ $why_choose_us?->content?->item_one_title }}"</h4>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__why_choose_item">
                        <div class="img">
                            <img src="{{ asset($why_choose_us?->global_content?->item_image_two) }}" alt="{{ $why_choose_us?->content?->item_two_title }}" class="img-fluid w-100">
                        </div>
                        <h4>{{ $why_choose_us?->content?->item_two_title }}</h4>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__why_choose_item last">
                        <div class="img">
                            <img src="{{ asset($why_choose_us?->global_content?->item_image_three) }}" alt="{{$why_choose_us?->content?->item_three_title}}" class="img-fluid w-100">
                        </div>
                        <h4>{{ $why_choose_us?->content?->item_three_title }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>