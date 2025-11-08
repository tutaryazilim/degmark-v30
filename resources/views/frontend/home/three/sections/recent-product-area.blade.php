<section class="wsus__recent_product pt_95 pb_100">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                <div class="wsus__section_heading heading_left mb_5">
                    <h5>{{ __('Save time with pre-installed software.') }}</h5>
                    <h2>{{ __('Recent Approved Products') }}</h2>
                </div>
            </div>
            <div class="col-xl-5 col-lg-6 wow fadeInRight" data-wow-duration="1s">
                <div class="wsus__recent_product_filter d-flex flex-wrap">
                    <ul class="nav nav-pills" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                                aria-selected="true"><i class="fas fa-magic"></i> {{ __('Popular') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-profile" type="button" role="tab"
                                aria-controls="pills-profile" aria-selected="false"><i class="fas fa-bolt"></i>
                                {{ __('Trending') }}</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-contact-tab" data-bs-toggle="pill"
                                data-bs-target="#pills-contact" type="button" role="tab"
                                aria-controls="pills-contact" aria-selected="false"><i class="far fa-bars"></i>
                                {{ __('New Items') }}</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="row mt_20 wow fadeInUp" data-wow-duration="1s">
            <div class="col-12">
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                        aria-labelledby="pills-home-tab" tabindex="0">
                        <div class="row">
                            @foreach ($best_selling_products as $best_selling_product)
                                <div class="col-xl-4 col-lg-6">
                                    <div class="wsus__recent_product_2_item">
                                        <div class="img">
                                            <img src="{{ $best_selling_product?->getThumbnailLink() }}"
                                                alt="{{ $best_selling_product?->title }}" class="img-fluid w-100">
                                        </div>
                                        <div class="text">
                                            <a
                                                href="{{ $best_selling_product?->getLink() }}">{{ $best_selling_product?->title }}</a>
                                            <p>{{ currency($best_selling_product?->getRegularPrice()) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                        tabindex="0">
                        <div class="row">
                            @foreach ($trending_products as $trending_product)
                                <div class="col-xl-4 col-lg-6">
                                    <div class="wsus__recent_product_2_item">
                                        <div class="img">
                                            <img src="{{ $trending_product?->getThumbnailLink() }}"
                                                alt="{{ $trending_product?->title }}" class="img-fluid w-100">
                                        </div>
                                        <div class="text">
                                            <a
                                                href="{{ $trending_product?->getLink() }}">{{ $trending_product?->title }}</a>
                                            <p>{{ currency($trending_product?->getRegularPrice(), false) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab"
                        tabindex="0">
                        <div class="row">
                            @foreach ($new_products as $new_product)
                                <div class="col-xl-4 col-lg-6">
                                    <div class="wsus__recent_product_2_item">
                                        <div class="img">
                                            <img src="{{ $new_product?->getThumbnailLink() }}"
                                                alt="{{ $new_product?->title }}" class="img-fluid w-100">
                                        </div>
                                        <div class="text">
                                            <a href="{{ $new_product?->getLink() }}">{{ $new_product?->title }}</a>
                                            <p>{{ currency($new_product?->getRegularPrice()) }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
