@extends('admin.master_layout')
@section('title')
    <title>{{ $title }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            {{-- Breadcrumb --}}
            <x-admin.breadcrumb title="{{ $title }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                $title => '#',
            ]" />
            <div class="section-body">
                <div class="mt-4 row">
                    {{-- Search filter --}}
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ request()->url() }}" method="GET" onchange="$(this).trigger('submit')"
                                    class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 form-group mb-3 mb-md-0">
                                            <div class="input-group">
                                                <x-admin.form-input name="keyword" placeholder="{{ __('Search') }}"
                                                    value="{{ request()->get('keyword') }}" />
                                                <button class="btn btn-primary" type="submit"><i
                                                        class="fas fa-search"></i></button>
                                            </div>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="category" id="category" class="select2">
                                                <x-admin.select-option value="" text="{{ __('Select Category') }}" />
                                                @foreach ($categories as $category)
                                                    <x-admin.select-option :selected="$category->slug == request()->query('category')" value="{{ $category->slug }}"
                                                        text="{{ $category->name }}" />
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="status" id="status" class="select2">
                                                <x-admin.select-option value="" text="{{ __('Select Status') }}" />
                                                @foreach (Modules\Product\app\Models\Product::getStatusOptions() as $key => $value)
                                                    <x-admin.select-option :selected="request('status') == $key" value="{{ $key }}"
                                                        text="{{ $value }}" />
                                                @endforeach
                                            </x-admin.form-select>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="order_by" id="order_by" class="select2">
                                                <x-admin.select-option value="" text="{{ __('Order By') }}" />
                                                <x-admin.select-option :selected="request('order_by') == '1'" value="1"
                                                    text="{{ __('ASC') }}" />
                                                <x-admin.select-option :selected="request('order_by') == '0'" value="0"
                                                    text="{{ __('DESC') }}" />
                                            </x-admin.form-select>
                                        </div>
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="par-page" id="par-page" class="select2">
                                                <x-admin.select-option value="" text="{{ __('Per Page') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '5'" value="5"
                                                    text="{{ __('5') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '10'" value="10"
                                                    text="{{ __('10') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '25'" value="25"
                                                    text="{{ __('25') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '50'" value="50"
                                                    text="{{ __('50') }}" />
                                                <x-admin.select-option :selected="request('par-page') == '100'" value="100"
                                                    text="{{ __('100') }}" />
                                                <x-admin.select-option :selected="request('par-page') == 'all'" value="all"
                                                    text="{{ __('All') }}" />
                                            </x-admin.form-select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="$title" />
                                @adminCan('product.create')
                                    <div>
                                        <x-admin.add-button href="javascript:;" data-bs-toggle="modal"
                                            data-bs-target="#create_modal" />
                                    </div>
                                @endadminCan
                            </div>
                            <div class="card-body">
                                <div class="table-responsive max-h-400">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="4%">{{ __('SN') }}</th>
                                                <th>{{ __('Details') }}</th>
                                                <th>{{ __('Price') }}</th>
                                                <th>{{ __('Published date') }}</th>
                                                @adminCan('product.update')
                                                    <th>{{ __('Trending') }}</th>
                                                    <th>{{ __('Feature') }}</th>
                                                    <th>{{ __('Best Selling') }}</th>
                                                @endadminCan
                                                <th>{{ __('Status') }}</th>
                                                <th width="15%">{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($products as $product)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}</td>
                                                    <td>
                                                        <div class="d-flex gap-2 my-2">
                                                            <img src="{{ $product?->getThumbnailLink() }}"
                                                                class="avatar-sm object-fit-cover" height="80"
                                                                width="80">
                                                            <div>
                                                                <a class="mb-0 text-capitalize"
                                                                    href="{{ $product?->getLink() }}"
                                                                    target="_blank">{{ $product?->title }}</a>
                                                                <p class="d-flex gap-2 text-success">
                                                                    <a class="text-success"
                                                                        href="{{ $product?->category->getLink() }}"
                                                                        target="_blank">{{ $product?->category?->name }}</a>
                                                                    <span>/</span>
                                                                    <a class="text-success"
                                                                        href="{{ $product?->subCategory->getLink() }}"
                                                                        target="_blank">{{ $product?->subCategory?->name }}</a>
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <p class="d-flex gap-2 justify-content-between">
                                                            <span>{{ __('Regular') }}</span>
                                                            <strong>{{ currency($product?->getRegularPrice()) }}</strong>
                                                        </p>
                                                        <p class="d-flex gap-2 justify-content-between">
                                                            <span>{{ __('Extended') }}</span>
                                                            <strong>{{ currency($product?->getExtendedPrice()) }}</strong>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        {{ formattedDateTime($product?->created_at) }}
                                                    </td>
                                                    @adminCan('product.update')
                                                        <td>
                                                            <input onchange="changeStatus('{{ $product?->slug }}','is_trending')"
                                                                type="checkbox" {{ $product?->is_trending ? 'checked' : '' }}
                                                                data-toggle="toggle" data-onlabel="{{ __('Yes') }}"
                                                                data-offlabel="{{ __('No') }}" data-onstyle="success"
                                                                data-offstyle="danger">
                                                        </td>
                                                        <td>
                                                            <input onchange="changeStatus('{{ $product?->slug }}','is_featured')"
                                                                type="checkbox" {{ $product?->is_featured ? 'checked' : '' }}
                                                                data-toggle="toggle" data-onlabel="{{ __('Yes') }}"
                                                                data-offlabel="{{ __('No') }}" data-onstyle="success"
                                                                data-offstyle="danger">
                                                        </td>
                                                        <td>
                                                            <input onchange="changeStatus('{{ $product?->slug }}','is_best_selling')"
                                                                type="checkbox" {{ $product?->is_best_selling ? 'checked' : '' }}
                                                                data-toggle="toggle" data-onlabel="{{ __('Yes') }}"
                                                                data-offlabel="{{ __('No') }}" data-onstyle="success"
                                                                data-offstyle="danger">
                                                        </td>
                                                    @endadminCan
                                                    <td>
                                                        @if ($product?->isPending())
                                                            <div class="badge bg-primary">{{ $product?->getStatusName() }}
                                                            </div>
                                                        @elseif($product?->isSoftRejected())
                                                            <div class="badge bg-dark">{{ $product?->getStatusName() }}
                                                            </div>
                                                        @elseif($product?->isResubmitted())
                                                            <div class="badge bg-info">{{ $product?->getStatusName() }}
                                                            </div>
                                                        @elseif($product?->isApproved())
                                                            <div class="badge bg-success">{{ $product?->getStatusName() }}
                                                            </div>
                                                        @elseif($product?->isDeleted())
                                                            <div class="badge bg-secondary">
                                                                {{ $product?->getStatusName() }}
                                                            </div>
                                                        @else
                                                            <div class="badge bg-danger">{{ $product?->getStatusName() }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="{{ route('admin.products.show', $product?->id) }}"
                                                            class="m-1 text-white btn btn-sm btn-info"><i
                                                                class="fa fa-eye"></i></a>
                                                        @if (checkAdminHasPermission('product.edit'))
                                                            <x-admin.edit-button :href="route('admin.products.edit', $product?->id)" />
                                                        @endif
                                                        @if (checkAdminHasPermission('product.delete') && !($product?->isDeleted() || $product?->isHardRejected()))
                                                            <x-admin.delete-button :id="$product->id"
                                                                onclick="deleteData" />
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <x-empty-table :name="__('Product')" route="" create="no"
                                                    :message="__('No data found!')" colspan="10" />
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if (request()->get('par-page') !== 'all')
                                    <div class="float-right">
                                        {{ $products->onEachSide(0)->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @adminCan('product.create')
        <div class="modal fade" id="create_modal" tabindex="-1" role="dialog" aria-labelledby="modelTitleId"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <form action="{{ route('admin.products.create') }}" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Category') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="container-fluid">
                            <x-admin.form-select name="category" id="category" class="form-select" required="true">
                                @foreach ($categories as $category)
                                    <x-admin.select-option :selected="$category->slug == old('category')" value="{{ $category->slug }}"
                                        text="{{ $category->name }}" />
                                @endforeach
                            </x-admin.form-select>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <x-admin.button type="submit" variant="success" text="{{ __('Continue') }}" />
                    </div>
                </form>
            </div>
        </div>
    @endadminCan
    @adminCan('product.delete')
        <div tabindex="-1" role="dialog" id="deleteModal" class="modal fade">
            <div class="modal-dialog" role="document">
                <form class="modal-content" id="deleteForm" action="" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Item Delete Confirmation') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>{{ __('Are You sure want to delete this item ?') }}</p>
                        <label for="deletion_reason">{{ __('Reason') }} <span class="text-danger">*</span></label>
                        <textarea maxlength="255" class="form-control text-area-5" name="deletion_reason" id="deletion_reason"></textarea>
                        @error('deletion_reason')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="modal-footer bg-whitesmoke br">
                        <x-admin.button variant="danger" data-bs-dismiss="modal" text="{{ __('Close') }}" />
                        <x-admin.button type="submit" text="{{ __('Yes, Delete') }}" />
                    </div>
                </form>
            </div>
        </div>
    @endadminCan
@endsection
@push('css')
    <style>
        .toggle.btn.btn-success, .toggle.btn.btn-danger {
            width: 64px!important;
            height: 25px!important;
            padding: 0 .7rem;
            line-height: 18px;
        }
    </style>
@endpush
@push('js')
    <script>
        @adminCan('product.delete')
        "use strict"

        function deleteData(id) {
            $("#deleteForm").attr("action", '{{ url('/admin/products/') }}' + "/" + id)
        }
        @endadminCan
        @adminCan('product.update')
        "use strict"

        function changeStatus(slug,column) {
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('/admin/products/toggle-field') }}" + "/" + slug+ "/" + column,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    if (err.responseJSON && err.responseJSON.message) {
                        toastr.error(err.responseJSON.message);
                    } else {
                        toastr.error("{{ __('Something went wrong, please try again') }}");
                    }
                }
            });
        }
        @endadminCan
    </script>
@endpush
