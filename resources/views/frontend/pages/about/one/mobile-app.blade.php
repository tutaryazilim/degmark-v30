<section class="wsus__download pt_130 pb_125 xs_pt_95 xs_pb_100"
    style="background: url({{ asset($mobile_app?->global_content?->background_image) }});">
    <div class="container">
        <div class="row">
            <div class="col-xxl-6 col-xl-7 col-lg-8 ms-auto wow fadeInRight" data-wow-duration="1s">
                <div class="wsus__download_text">
                    <h2>{!! processText($mobile_app?->content?->title_one) !!}</h2>
                    <h2> {{ $mobile_app?->content?->title_two }}</h2>
                    <p>
                        {{ $mobile_app?->content?->sub_title }}
                    </p>
                    <ul class="d-flex flex-wrap">
                        <li>
                            <a target="_blank" href="{{ $setting?->app_store_link }}">
                                <img src="{{ asset('frontend/images/download_icon_1.png') }}" alt="Apple store">
                            </a>
                        </li>
                        <li>
                            <a target="_blank" href="{{ $setting?->play_store_link }}">
                                <img src="{{ asset('frontend/images/download_icon_2.png') }}" alt="Play store">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
