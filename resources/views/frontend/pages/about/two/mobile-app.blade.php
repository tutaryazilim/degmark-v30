<section class="wsus__download pt_50 pb_50" style="background: url({{asset($mobile_app?->global_content?->background_image)}});">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 wow fadeInLeft" data-wow-duration="1s">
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
            <div class="col-lg-5 wow bounceIn" data-wow-duration="1s">
                <div class="wsus__download_img_2">
                    <img src="{{asset($mobile_app?->global_content?->foreground_image)}}" alt="Download">
                </div>
            </div>
        </div>
    </div>
</section>