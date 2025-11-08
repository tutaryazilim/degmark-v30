<section class="wsus__banner">
    <div class="container">
        <div class="row">
            <div class="col-xl-9 col-md-10 m-auto">
                <div class="wsus__banner_text wow fadeInUp" data-wow-duration="1s">
                    <h1>{{ $hero?->content?->title  }}</h1>
                    <p>{{ $hero?->content?->sub_title  }}</p>
                    <form action="{{route('products.index')}}" method="GET">
                        <select class="select_js" name="category">
                            <option value="">{{__('All Categories')}}</option>
                            @foreach (mainCategories() as $category)
                                <option value="{{ $category?->slug }}">{{ $category?->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="keyword" placeholder="{{__('Search your products')}}...">
                        <button class="common_btn2" type="submit"><i class="far fa-search"></i>{{__('Search')}}</button>
                    </form>
                    <ul class="wsus__banner_counter d-flex flex-wrap justify-content-center mt_20">
                        <li>
                            <span class="counter">{{ $hero?->global_content?->total_product }}</span>
                            <span>{{__('k')}}+</span>
                            {{__('Products')}}
                        </li>
                        <li>
                            <span class="counter">{{ $hero?->global_content?->total_user }}</span>
                            <span>{{__('k')}}+</span>
                            {{__('Users')}}
                        </li>
                        <li>
                            <span class="counter">{{ $hero?->global_content?->total_sold }}</span>
                            <span>+</span>
                            {{__('Million Sells')}}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="background_animi_area">
        <ul class="bg_animation">
            <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1800ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1900ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 2000ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 2100ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 2200ms"></li>
        </ul>
        <ul class="bg_animation bg_animation_r d-none d-md-block">
            <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1800ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1900ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 2000ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 2100ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 2200ms"></li>
        </ul>
    </div>
</section>