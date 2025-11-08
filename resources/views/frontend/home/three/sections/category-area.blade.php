<div class="wsus__categories wsus__categories_2 wsus__categories_3 mt_15">
    <div class="container">
        <div class="row">
            @foreach (mainCategories()->take($home_category_list) as $key => $category)
                <div class="col-xl-2 col-sm-6 col-md-4 col-lg-3 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__categories_item">
                        <div class="icon">
                            <img src="{{ asset($category?->image) }}" alt="{{ $category?->name }}" class="img-fluid w-100">
                        </div>
                        <h3>{{ $category?->name }}</h3>
                        <a class="view_all" href="{{ $category?->getLink() }}">{{__('View All')}} <i class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>