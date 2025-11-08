<section class="wsus__banner wsus__banner_2" style="background: url({{ asset('frontend/images/banner_bg_2.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 wow fadeInLeft" data-wow-duration="1s">
                <div class="wsus__banner_text">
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
                    <ul class="wsus__banner_counter d-flex flex-wrap mt_20">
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
            <div class="col-xl-6 wow fadeInRight" data-wow-duration="1s">
                <div class="wsus__banner_img">
                    <div class="img">
                        <img src="{{ asset($hero?->global_content?->image) }}" alt="{{ $hero?->content?->title  }}" class="img-fluid w-100">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>