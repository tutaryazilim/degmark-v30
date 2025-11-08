<section class="wsus__testimonial pt_95 pb_100">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__section_heading mb_40">
                    <h5>{{ __('See What Our Customers Are Saying') }}</h5>
                    <h2>{{ __('Our Customer feedback') }}</h2>
                </div>
            </div>
        </div>
        <div class="row testi_slider">
            @foreach ($testimonials as $testimonial)
                <div class="col-xl-6 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__testimonial_item">
                        <p class="description">
                            {!! clean($testimonial?->comment) !!}
                        </p>
                        <p class="rating">
                            @for ($i = 1; $i <= 5; $i++)
                                @if ($i <= $testimonial?->rating)
                                    <i class="fas fa-star"></i>
                                @elseif ($i - 0.5 <= $testimonial?->rating)
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </p>
                        <div class="wsus__testimonial_footer d-flex flex-wrap">
                            <div class="img">
                                <img src="{{ asset($testimonial?->image) }}" alt="testimonial" class="img-fluid w-100">
                            </div>
                            <div class="text">
                                <h4>{{ $testimonial?->name }}</h4>
                                <p>{!! clean($testimonial?->designation) !!}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
