@extends('admin.master_layout')
@section('title')
    <title>{{ $setting?->app_name }} - {{ $title }}</title>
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
                                        @php
                                            $authors = App\Models\User::select('id', 'name')->active()->verify()->unbanned()->onlyAuthor()->get();
                                        @endphp
                                        <div class="col-md-2 form-group mb-3 mb-md-0">
                                            <x-admin.form-select name="user" id="user" class="select2">
                                                <x-admin.select-option value="" text="{{ __('Select Author') }}" />
                                                @foreach ($authors as $author)
                                                    <x-admin.select-option :selected="$author->id == request()->query('user')" value="{{ $author->id }}"
                                                        text="{{ $author->name }}" />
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
                                <x-admin.form-title :text="__('Products')" />
                            </div>
                            <div class="card-body">
                                <div class="table-responsive max-h-400">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th width="4%">{{ __('SN') }}</th>
                                                <th width="30%">{{ __('Details') }}</th>
                                                <th width="10%">{{ __('Author') }}</th>
                                                <th width="10%">{{ __('Price') }}</th>
                                                <th width="15%">{{ __('Published date') }}</th>
                                                <th width="15%">{{ __('Status') }}</th>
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
                                                        {{$product?->author->name}}
                                                    </td>
                                                    <td>
                                                        <p class="d-flex gap-3 justify-content-between">
                                                            <span>{{ __('Regular') }}</span>
                                                            <strong>{{ currency($product?->getRegularPrice()) }}</strong>
                                                        </p>
                                                        <p class="d-flex gap-3 justify-content-between">
                                                            <span>{{ __('Extended') }}</span>
                                                            <strong>{{ currency($product?->getExtendedPrice()) }}</strong>
                                                        </p>
                                                    </td>
                                                    <td>
                                                        {{ formattedDateTime($product?->created_at) }}
                                                    </td>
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
                                                        <a href="{{ route('admin.review.products.show', $product?->slug) }}"
                                                            class="m-1 text-white btn btn-sm btn-info"><i
                                                                class="fa fa-eye"></i></a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <x-empty-table :name="__('Product')" route="" create="no"
                                                    :message="__('No data found!')" colspan="7" />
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
@endsection
