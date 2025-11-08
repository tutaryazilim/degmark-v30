<section class="wsus__categories pt_95 pb_100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8 m-auto wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__section_heading mb_25">
                    <h5>{{ __('Seamless Solutions for a Smarter Digital Experience') }}</h5>
                    <h2>{{ __('Browse Best Categories') }}</h2>
                </div>
            </div>
        </div>
        <div class="row wow fadeInUp" data-wow-duration="1s">
            @foreach (mainCategories()->take($home_category_list) as $key => $category)
                <div class="col-xl-2 col-6 col-md-4 col-lg-3">
                    <div class="wsus__categories_item">
                        <div class="icon">
                            <img src="{{ asset($category?->image) }}" alt="{{ $category?->name }}"
                                class="img-fluid w-100">
                        </div>
                        <h3>{{ $category?->name }}</h3>
                        <a class="view_all" href="{{ $category?->getLink() }}">{{ __('View All') }} <i
                                class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
