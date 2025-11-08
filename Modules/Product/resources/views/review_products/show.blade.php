@extends('admin.master_layout')
@section('title')
    <title>{{ $setting?->app_name }} - {{ $product?->title }}</title>
@endsection
@use('Modules\Product\app\Models\Product')
@php
    $reason_field_allow_list = [Product::STATUS_PENDING, Product::STATUS_RESUBMITTED, Product::STATUS_APPROVED];
@endphp
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ $product?->title }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Products') => url()->previous(),
                $product?->title => '#',
            ]" />
            <div class="section-body">
                <div class="text-end mb-3">
                    <x-admin.back-button :href="route('admin.products.index')" />
                </div>
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-pills" id="myTab3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active show" id="home-tab3" data-bs-toggle="tab" href="#home3"
                                            role="tab" aria-controls="home"
                                            aria-selected="true">{{ __('Product Details') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="profile-tab3" data-bs-toggle="tab" href="#profile3"
                                            role="tab" aria-controls="profile"
                                            aria-selected="false">{{ __('Histories') }}</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="status-tab3" data-bs-toggle="tab" href="#statusChange"
                                            role="tab" aria-controls="status"
                                            aria-selected="false">{{ __('Change Status') }}</a>
                                    </li>

                                </ul>
                                <div class="tab-content" id="myTabContent2">
                                    <div class="tab-pane fade active show" id="home3" role="tabpanel"
                                        aria-labelledby="home-tab3">
                                        <div id="accordion">
                                            <div class="accordion">
                                                <div class="accordion-header collapsed" role="button"
                                                    data-bs-toggle="collapse" data-bs-target="#panel-body-1"
                                                    aria-expanded="true">
                                                    <h4>{{ __('Thumbnail') }}</h4>
                                                </div>
                                                <div class="accordion-body collapse show" id="panel-body-1"
                                                    data-parent="#accordion">
                                                    <img class="w-auto rounded-2" height="100px"
                                                        src="{{ $product?->getThumbnailLink() }}"
                                                        alt="{{ $product?->title }}">
                                                </div>
                                            </div>
                                            @if ($product?->preview_image)
                                                <div class="accordion">
                                                    <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                        data-bs-target="#panel-body-2" aria-expanded="false">
                                                        <h4>{{ __('Preview Image') }}</h4>
                                                    </div>
                                                    <div class="accordion-body collapse" id="panel-body-2"
                                                        data-parent="#accordion">
                                                        <img class="img-fluid" src="{{ $product?->getPreviewImageLink() }}"
                                                            alt="{{ $product?->title }}">
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($product?->preview_audio)
                                                <div class="accordion">
                                                    <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                        data-bs-target="#panel-body-a" aria-expanded="false">
                                                        <h4>{{ __('Preview Audio') }}</h4>
                                                    </div>
                                                    <div class="accordion-body collapse" id="panel-body-a"
                                                        data-parent="#accordion">
                                                        <audio controls class="w-100" controlsList="nodownload">
                                                            <source src="{{ $product?->getPreviewAudioLink() }}" />
                                                        </audio>
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($product?->preview_video)
                                                <div class="accordion">
                                                    <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                        data-bs-target="#panel-body-v" aria-expanded="false">
                                                        <h4>{{ __('Preview Video') }}</h4>
                                                    </div>
                                                    <div class="accordion-body collapse" id="panel-body-v"
                                                        data-parent="#accordion">
                                                        <video controls class="w-100" controlsList="nodownload">
                                                            <source src="{{ $product?->getPreviewVideoLink() }}">
                                                        </video>
                                                    </div>
                                                </div>
                                            @endif
                                            @if ($product?->screenshots)
                                                <div class="accordion">
                                                    <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                        data-bs-target="#panel-body-3" aria-expanded="false">
                                                        <h4>{{ __('Screenshots') }}</h4>
                                                    </div>
                                                    <div class="accordion-body collapse" id="panel-body-3"
                                                        data-parent="#accordion">
                                                        <div id="carouselExampleFade" class="carousel slide carousel-fade"
                                                            data-bs-ride="carousel">
                                                            <div class="carousel-inner">
                                                                @foreach ($product?->getScreenshotLinks() as $screenshot)
                                                                    <div
                                                                        class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                                                        <img class="d-block w-100"
                                                                            src="{{ $screenshot }}"
                                                                            alt="{{ $product?->title }}">
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                            <a class="carousel-control-prev" href="#carouselExampleFade"
                                                                role="button" data-bs-slide="prev">
                                                                <span class="carousel-control-prev-icon"
                                                                    aria-hidden="true"></span>
                                                                <span class="sr-only">{{ __('Previous') }}</span>
                                                            </a>
                                                            <a class="carousel-control-next" href="#carouselExampleFade"
                                                                role="button" data-bs-slide="next">
                                                                <span class="carousel-control-next-icon"
                                                                    aria-hidden="true"></span>
                                                                <span class="sr-only">{{ __('Next') }}</span>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="accordion">
                                                <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                    data-bs-target="#panel-body-4" aria-expanded="false">
                                                    <h4>{{ __('Description') }}</h4>
                                                </div>
                                                <div class="accordion-body collapse" id="panel-body-4"
                                                    data-parent="#accordion">
                                                    {!! $product?->description !!}
                                                </div>
                                            </div>
                                            <div class="accordion">
                                                <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                    data-bs-target="#panel-body-5" aria-expanded="false">
                                                    <h4>{{ __('Category and Attributes') }}</h4>
                                                </div>
                                                <div class="accordion-body collapse" id="panel-body-5"
                                                    data-parent="#accordion">
                                                    <div class="mb-3 p-3 bg-light border rounded-2">
                                                        <h6 class="mb-3">{{ __('Category') }}</h6>
                                                        <div class="input-group">
                                                            <x-admin.form-input value="{{ $product?->category?->name }}"
                                                                readonly />
                                                            <a target="_blank"
                                                                href="{{ $product?->category->getLink() }}"
                                                                class="btn btn-info"><i class="fas fa-link"></i></a>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3 p-3 bg-light border rounded-2">
                                                        <h6 class="mb-3">{{ __('Sub Category') }}</h6>
                                                        <div class="input-group">
                                                            <x-admin.form-input
                                                                value="{{ $product?->subCategory?->name }}" readonly />
                                                            <a target="_blank"
                                                                href="{{ $product?->subCategory->getLink() }}"
                                                                class="btn btn-info"><i class="fas fa-link"></i></a>
                                                        </div>
                                                    </div>
                                                    @if ($product?->options && count($product?->options) > 0)
                                                        @foreach ($product?->options as $key => $option)
                                                            @php
                                                                $decodedOption =
                                                                    is_string($option) && str_starts_with($option, '[')
                                                                        ? json_decode($option, true)
                                                                        : $option;
                                                            @endphp
                                                            <div class="p-3 bg-light border rounded-2 mb-3">
                                                                <h6 class="mb-3">{{ $key }}</h6>
                                                                <div class="row row-cols-auto g-2">
                                                                    @if (is_array($decodedOption))
                                                                        @foreach ($decodedOption as $subOption)
                                                                            <div class="col">
                                                                                <div
                                                                                    class="badge bg-success rounded-2 fw-light fs-6 px-3 py-2">
                                                                                    {{ $subOption }}
                                                                                </div>
                                                                            </div>
                                                                        @endforeach
                                                                    @else
                                                                        <div
                                                                            class="badge bg-success rounded-2 fw-light fs-6 px-3 py-2">
                                                                            {{ $decodedOption }}
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                    <div class="mb-3 p-3 bg-light border rounded-2">
                                                        <h6 class="mb-3">{{ __('Tags') }}</h6>
                                                        @php
                                                            $tags = json_decode($product?->tags, true);
                                                            $tagString = implode(
                                                                '',
                                                                array_map(function ($tag) use ($product) {
                                                                    return '<a class="btn btn-sm btn-success" href="' .
                                                                        $product?->getLink() .
                                                                        '?tag=' .
                                                                        html_decode($tag['value']) .
                                                                        '">#' .
                                                                        $tag['value'] .
                                                                        '</a>';
                                                                }, $tags),
                                                            );
                                                        @endphp
                                                        {!! $tagString !!}
                                                    </div>
                                                    @if ($product?->version)
                                                        <div class="mb-3 p-3 bg-light border rounded-2">
                                                            <h6 class="mb-3">{{ __('Version') }}</h6>
                                                            <x-admin.form-input value="{{ $product?->version }}"
                                                                readonly />
                                                        </div>
                                                    @endif
                                                    @if ($product?->demo_link)
                                                        <div class="p-3 bg-light border rounded-2">
                                                            <h6 class="mb-3">{{ __('Demo Link') }}</h6>
                                                            <div class="input-group">
                                                                <x-admin.form-input value="{{ $product?->getDemoLink() }}"
                                                                    readonly />
                                                                <a target="_blank" href="{{ $product?->getDemoLink() }}"
                                                                    class="btn btn-info"><i class="fas fa-link"></i></a>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="accordion">
                                                <div class="accordion-header" role="button" data-bs-toggle="collapse"
                                                    data-bs-target="#panel-body-6" aria-expanded="false">
                                                    <h4>{{ __('Licenses Price') }}</h4>
                                                </div>
                                                <div class="row accordion-body collapse" id="panel-body-6"
                                                    data-parent="#accordion">
                                                    <div class="col-md-6">
                                                        <div class="p-3 bg-light border rounded-2">
                                                            <h6 class="mb-3">{{ __('Regular License Price') }}
                                                            </h6>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span
                                                                        class="input-group-text">{{ session('currency_icon', "$") }}</span>
                                                                </div>
                                                                <x-admin.form-input
                                                                    value="{{ currency($product?->getRegularPrice(), false) }}" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 bg-light border rounded-2">
                                                            <h6 class="mb-3">{{ __('Extended License Price') }}
                                                            </h6>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span
                                                                        class="input-group-text">{{ session('currency_icon', "$") }}</span>
                                                                </div>
                                                                <x-admin.form-input
                                                                    value="{{ currency($product?->getExtendedPrice(), false) }}" />
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="profile3" role="tabpanel"
                                        aria-labelledby="profile-tab3">
                                        <div class="row">
                                            @foreach ($product?->histories as $history)
                                                <div class="col-md-6 col-lg-6">
                                                    <div class="card card-primary shadow">
                                                        <div class="card-header">
                                                            <h4>{{ $history->title }}</h4>
                                                            <div class="card-header-action">
                                                                {{ formattedDateTime($history->created_at) }}
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <p>{{ $history->body }}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="tab-pane fade" id="statusChange" role="tabpanel"
                                        aria-labelledby="status-tab3">
                                        <div class="row">
                                            <div class="col-12">
                                                @if (!$can_not_review)
                                                    <div class="card">
                                                        <div class="card-body">
                                                            <div class="alert alert-warning alert-has-icon">
                                                                <div class="alert-icon"><i class="far fa-lightbulb"></i>
                                                                </div>
                                                                <div class="alert-body">
                                                                    <div class="alert-title">{{ __('Warning') }}</div>
                                                                    {{ __('This option allows you to update the product status, enabling you to restore or modify the product') }}
                                                                </div>
                                                            </div>
                                                            <form
                                                                action="{{ route('admin.review.products.status-update', $product?->slug) }}"
                                                                method="POST">
                                                                @csrf
                                                                <div id="reason_box" @class([
                                                                    'd-none' => in_array(old('status'), $reason_field_allow_list),
                                                                ])>
                                                                    <label for="reason">{{ __('Reason') }} <span
                                                                            class="text-danger">*</span></label>
                                                                    <textarea maxlength="255" class="form-control text-area-5" name="reason" id="reason"></textarea>
                                                                    @error('reason')
                                                                        <span class="text-danger">{{ $message }}</span>
                                                                    @enderror
                                                                </div>

                                                                <x-admin.form-select name="status" id="status"
                                                                    class="select2" label="{{ __('Status') }}"
                                                                    required="true">
                                                                    @foreach (Product::getStatusOptions() as $key => $value)
                                                                        @if (in_array($key, [Product::STATUS_PENDING, Product::STATUS_RESUBMITTED, Product::STATUS_DELETED]))
                                                                            @continue
                                                                        @endif
                                                                        <x-admin.select-option :selected="old('status', $product?->status) ==
                                                                            $key"
                                                                            value="{{ $key }}"
                                                                            text="{{ $value }}" />
                                                                    @endforeach
                                                                </x-admin.form-select>
                                                                <div class="text-center mt-3">
                                                                    <x-admin.update-button :text="__('Change')" />
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="alert alert-info alert-has-icon">
                                                        <div class="alert-icon"><i class="far fa-lightbulb"></i>
                                                        </div>
                                                        <div class="alert-body">
                                                            <div class="alert-title">{{ __('Info') }}</div>
                                                            {{ __('You have already reviewed this product.') }}
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-striped">
                                    <tbody>
                                        <tr>
                                            <th>{{ __('ID') }}</th>
                                            <td class="text-end">#{{ $product?->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Title') }}</th>
                                            <td class="text-end">{{ $product?->title }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Category') }}</th>
                                            <td>
                                                <p class="d-flex justify-content-end gap-2 text-success">
                                                    <a class="text-success" href="{{ $product?->category->getLink() }}"
                                                        target="_blank">{{ $product?->category?->name }}</a>
                                                    <span>/</span>
                                                    <a class="text-success"
                                                        href="{{ $product?->subCategory->getLink() }}"
                                                        target="_blank">{{ $product?->subCategory?->name }}</a>
                                                </p>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Author') }}</th>
                                            <td class="text-end">{{ $product?->author->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>{{ __('Status') }}</th>
                                            <td class="text-end">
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
                                        </tr>
                                        <tr>
                                            <th>{{ __('Published date') }}</th>
                                            <td class="text-end">{{ formattedDateTime($product?->created_at) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <a href="{{ $product?->getLink() }}" target="_blank"
                                    class="btn btn-outline-primary d-block mb-2"><i class="fas fa-eye"></i>
                                    {{ __('View') }}</a>
                                <a href="{{ route('admin.product.download', $product?->slug) }}"
                                    class="btn btn-success d-block"><i class="fas fa-download"></i>
                                    {{ __('Download') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <script src="{{ asset('global/js/product-price-calculate.js') }}?v={{ $setting?->version }}"></script>
    <script>
        $(document).ready(function() {
            const reasonFieldAllowList = {!! json_encode($reason_field_allow_list) !!};
            const reasonBox = $('#reason_box');

            $('#status').on('change', function() {
                reasonBox.toggleClass('d-none', reasonFieldAllowList.includes(parseInt(this.value)));
            });
        })
    </script>
@endpush
