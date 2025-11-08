@extends('frontend.layouts.master')

@section('meta_title', __('Select product category'))
@section('meta_description', __('Select product category'))

@section('contents')
    <section class="upload_product pt_190 xs_pt_160 pb_245" style="background: url({{asset('frontend/images/upload_bg.jpg')}});">
        <div class="container">
            <div class="row">
                <div class="col-xl-5 col-lg-6 wow fadeInLeft" data-wow-duration="1s">
                    <form class="upload_product_text" action="{{ route('vendor.products.create') }}" method="GET">
                        <h3>{{ __('Product Upload') }}</h3>
                        <h6>{{ __('Select Products Type') }}</h6>
                        <select class="select_js" name="category">
                            @foreach (mainCategories() as $category)
                                <option value="{{ $category?->slug }}">{{ $category?->name }}</option>
                            @endforeach
                        </select>
                        <h5>{{ $product_category_page?->title }}</h5>
                        <p>{{ $product_category_page?->description }}</p>
                        <ul class="d-flex flex-wrap align-items-center">
                            <li><a class="cancel" href="{{ url()->previous() }}">{{ __('cancel') }}</a></li>
                            <li><button class="next" type="submit">{{ __('Next') }}</button></li>
                        </ul>
                    </form>
                </div>
                <div class="col-xl-6 col-lg-6 offset-xl-1 wow fadeInRight" data-wow-duration="1s">
                    <div class="upload_product_img">
                        <img src="{{ asset($product_category_page?->image) }}" alt="upload" class="img-fluid w-100 object-fit-contain">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
