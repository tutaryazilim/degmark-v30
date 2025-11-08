<section class="wsus__download wsus__download_3 pt_100 pb_100">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 wow bounceIn" data-wow-duration="1s">
                <div class="wsus__download_3_img">
                    <img src="{{asset($mobile_app?->global_content?->background_image)}}" alt="{{ $mobile_app?->content?->title_two }}" class="img-fluid w-100">
                </div>
            </div>
            <div class="col-lg-6 wow fadeInRight" data-wow-duration="1s">
                <div class="wsus__download_text">
                    <h2>{!! processText($mobile_app?->content?->title_one) !!}</h2>
                    <h2>{{ $mobile_app?->content?->title_two }}</h2>
                    <p>
                        {{ $mobile_app?->content?->sub_title }}
                    </p>
                    <ul class="d-flex flex-wrap">
                        <li>
                            <a target="_blank" href="{{ $setting?->app_store_link }}">
                                <img src="{{ asset('frontend/images/download_icon_3.png') }}" alt="Apple store">
                            </a>
                        </li>
                        <li>
                            <a target="_blank" href="{{ $setting?->play_store_link }}">
                                <img src="{{ asset('frontend/images/download_icon_4.png') }}" alt="Play store">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>