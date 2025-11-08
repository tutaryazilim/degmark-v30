<section class="wsus__banner wsus__banner_3 m-0 pt_170 pb_80">
    <div class="container">
        <div class="wsus__banner_3_content" style="background: url({{ asset('frontend/images/banner_bg_3.jpg') }});">
            <div class="row justify-content-between">
                <div class="col-xl-7 wow fadeInLeft" data-wow-duration="1s">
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
                    </div>
                </div>
                <div class="col-xl-4 wow fadeInRight" data-wow-duration="1s">
                    <div class="wsus__banner_img wsus__banner_img_3">
                        <img src="{{asset($hero?->global_content?->image)}}" alt="banner" class="img-fluid w-100">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>