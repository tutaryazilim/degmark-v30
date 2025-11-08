<section class="wsus__counter_2">
    <div class="wsus__single_counter2_area pt_100 pb_250" style="background: url( {{asset($counter_section?->global_content?->background_image)}});">
        <div class="container">
            <div class="row">
                <div class="col-xl-4 col-md-6 col-lg-4 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__single_counter2">
                        <div id="bluecircle" data-percent="{{ $counter_section?->global_content?->counter_one }}" class="red big"></div>
                        <h4>{{ $counter_section?->content?->counter_one_title }}</h4>
                        <p>{{ $counter_section?->content?->counter_one_sub_title }}</p>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__single_counter2">
                        <div id="bluecircle" data-percent="{{ $counter_section?->global_content?->counter_two }}" class="pink big"></div>
                        <h4>{{ $counter_section?->content?->counter_two_title }}</h4>
                        <p>{{ $counter_section?->content?->counter_two_sub_title }}</p>
                    </div>
                </div>
                <div class="col-xl-4 col-md-6 col-lg-4 wow fadeInRight" data-wow-duration="1s">
                    <div class="wsus__single_counter2">
                        <div id="bluecircle" data-percent="{{ $counter_section?->global_content?->counter_three }}" class="orange big"></div>
                        <h4>{{ $counter_section?->content?->counter_three_title }}</h4>
                        <p>{{ $counter_section?->content?->counter_three_sub_title }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="wsus__single_counter2_text_area">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__single_counter2_text">
                        <h3>{{ $counter_section?->content?->item_one_title }}</h3>
                        <p>{{ $counter_section?->content?->item_one_sub_title }}</p>
                        <a class="common_btn color_yellow" href="{{ $counter_section?->global_content?->item_one_link }}">{{__('Buy Goods')}}</a>
                        <span class="icon">
                            <img src="{{ asset( $counter_section?->global_content?->item_image_one) }}" alt="buy Goods" class="img-fluid w-100">
                        </span>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__single_counter2_text">
                        <h3>{{ $counter_section?->content?->item_two_title }}</h3>
                        <p>{{ $counter_section?->content?->item_two_sub_title }}</p>
                        <a class="common_btn" href="{{ $counter_section?->global_content?->item_two_link }}">{{__('Buy Goods')}}</a>
                        <span class="icon">
                            <img src="{{ asset( $counter_section?->global_content?->item_image_two ) }}" alt="buy Goods" class="img-fluid w-100">
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>