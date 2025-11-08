<section class="wsus__testimonial_3 pt_95 pb_100" style="background: url( {{asset('frontend/images/testimonial3-bg.webp')}});">
    <div class=" container">
        <div class="row">
            <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__section_heading mb_40">
                    <h5>{{ __('See What Our Customers Are Saying') }}</h5>
                    <h2>{{ __('Our Customer feedback') }}</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 wow fadeInLeft" data-wow-duration="1s">
                <div class="wsus__testi_slider_top">

                    @foreach ($testimonials as $testimonial)
                    <div class="wsus__testi_slider_item_3">
                        <p>
                            {!! clean($testimonial?->comment) !!}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-xl-6 col-md-10 col-lg-8 m-auto wow fadeInRight" data-wow-duration="1s">
                <div class="wsus__testi_slider_bottom">

                    @foreach ($testimonials as $testimonial)
                    <div class="wsus__testi_slider_bottom_item">
                        <div class="img">
                            <img src="{{ asset($testimonial?->image) }}" alt="{{ $testimonial?->name }}" class="img-fluid w-100">
                        </div>
                        <div class="bio">
                            <h4>{{ $testimonial?->name }}</h4>
                            <p>{!! clean($testimonial?->designation) !!}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>