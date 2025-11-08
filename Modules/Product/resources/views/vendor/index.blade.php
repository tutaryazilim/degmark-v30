@use('Modules\Product\app\Models\Product')
<x-frontend.dashboard-master-layout :title="__('Products')">
    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Products') }}</h5>
                <p>{{ __('Easily manage your products, update details, and track their status.') }}</p>
            </div>
            <div class="wsus__dashboard_contant_btn">
                <a href="{{ route('select.product.category') }}" class="common_btn">{{ __('Upload Product') }}</a>
            </div>
        </div>

        <form action="{{ url()->current() }}" method="GET" class="wsus__dash_course_searchbox">
            <div class="input">
                <input name="search" value="{{ request('search') }}" type="text"
                    placeholder="{{ __('Search Your Product') }}">
                <button type="submit"><i class="far fa-search"></i></button>
            </div>
            <div class="selector">
                <select name="orderby" class="select_js" id="orderby">
                    <option value="latest" @selected(request('orderby') == 'latest')>{{ __('Sort by latest') }}</option>
                    <option value="oldest" @selected(request('orderby') == 'oldest')>{{ __('Sort by oldest') }}</option>
                    <option value="rating" @selected(request('orderby') == 'rating')>{{ __('Sort by average rating') }}
                    </option>
                    <option value="price" @selected(request('orderby') == 'price')>{{ __('Sort by price: low to high') }}
                    </option>
                    <option value="price-desc" @selected(request('orderby') == 'price-desc')>
                        {{ __('Sort by price: high to low') }}</option>
                </select>
            </div>
        </form>

        <div class="wsus__dash_course_table">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th class="image">
                                        {{ __('image') }}
                                    </th>
                                    <th class="details">
                                        {{ __('Details') }}
                                    </th>
                                    <th class="sale">
                                        {{ __('Price') }}
                                    </th>
                                    <th class="status">
                                        {{ __('Status') }}
                                    </th>
                                        <th class="action">
                                            {{ __('Action') }}
                                        </th>
                                </tr>
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="image">
                                            <div class="image_category">
                                                <img src="{{ asset($product?->getThumbnailLink()) }}"
                                                    alt="{{ $product?->title }}" class="img-fluid w-100">
                                            </div>
                                        </td>
                                        <td class="details">
                                            <p class="rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= floor($product?->reviews_avg_rating))
                                                        <i class="fas fa-star"></i>
                                                    @elseif ($i - 0.5 <= $product?->reviews_avg_rating)
                                                        <i class="fas fa-star-half-alt"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                                <span>({{ $product?->reviews_count }})</span>
                                            </p>
                                            <a class="title"
                                                href="{{ $product?->getLink() }}">{{ $product?->title }}</a>

                                        </td>
                                        <td class="sale">
                                            <p>{{ currency($product?->getRegularPrice()) }}</p>
                                        </td>
                                        <td class="status">
                                            @if ($product?->isPending())
                                                <p class="pending">{{ $product?->getStatusName() }}</p>
                                            @elseif($product?->isSoftRejected())
                                                <p class="dark">{{ $product?->getStatusName() }}</p>
                                            @elseif($product?->isResubmitted())
                                                <p class="secondary">{{ $product?->getStatusName() }}</p>
                                            @elseif($product?->isApproved())
                                                <p class="success">{{ $product?->getStatusName() }}</p>
                                            @else
                                                <p class="danger">{{ $product?->getStatusName() }}</p>
                                            @endif
                                        </td>
                                        <td class="action">
                                            @if (in_array($product?->status,[Product::STATUS_SOFT_REJECTED, Product::STATUS_APPROVED, Product::STATUS_RESUBMITTED]))
                                                <a class="edit"
                                                    href="{{ route('vendor.products.edit', $product?->id) }}"><i
                                                        class="far fa-edit"></i></a>
                                            @endif
                                            <a class="del" data-bs-toggle="modal" data-bs-target="#dataDelete"
                                                data-product="{{ $product?->id }}" href="javascript:;"><i
                                                    class="fas fa-trash-alt"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <td colspan="5">
                                        <div class="col-12 text-center text-danger my-3">
                                            <h2>{{ __('Product Not Found') }}</h2>
                                        </div>
                                    </td>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($products->hasPages())
        <div class="row">
            <div class="col-12">
                {{ $products->links('frontend.custom_pagination') }}
            </div>
        </div>
    @endif

    <div class="modal fade" id="dataDelete" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">{{ __('Product Delete Confirmation') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        {{ __('Are You sure delete this product') }} ?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger"
                            data-bs-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-primary">{{ __('Yes, Delete') }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('frontend_js')
        <script>
            $(document).ready(function() {
                'use strict';
                $(document).on('click', '.del', function() {
                    var id = $(this).data('product');
                    $("#deleteForm").attr("action", '{{ url('/seller/products/') }}' + "/" + id);
                });
                $(document).on('change', '#orderby', function() {
                    $(this).closest('form').submit();
                });
            });
        </script>
    @endpush
</x-frontend.dashboard-master-layout>
