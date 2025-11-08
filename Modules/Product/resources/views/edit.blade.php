@extends('admin.master_layout')
@section('title')
    <title>
        {{ __('Edit Product') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Edit Product') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Products') => route('admin.products.index'),
                __('Edit Product') => '#',
            ]" />
            <div class="section-body">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="text-end mb-3">
                            <x-admin.back-button :href="route('admin.products.index')" />
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.products.update', $product?->id) }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <x-admin.form-input id="title" name="title" label="{{ __('Title') }}"
                                            placeholder="{{ __('Enter Title') }}"
                                            value="{{ old('title', $product?->title) }}" required="true" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-editor id="description" name="description"
                                            label="{{ __('Description') }}" value="{!! old('description', $product?->description) !!}"
                                            required="true" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-select label="{{ __('Category') }}" disabled>
                                            <x-admin.select-option selected value="{{ $category->slug }}"
                                                text="{{ $category->name }}" />
                                        </x-admin.form-select>
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-select label="{{ __('Sub Category') }}" disabled>
                                            <x-admin.select-option selected value="{{ $product?->subCategory->slug }}"
                                                text="{{ $product?->subCategory->name }}" />
                                        </x-admin.form-select>
                                    </div>
                                    @foreach ($category->categoryOptions as $categoryOption)
                                        <div class="form-group">
                                            @php
                                                $categoryOptionName = $categoryOption->name;
                                                $options = is_array($categoryOption->options)
                                                    ? $categoryOption->options
                                                    : json_decode($categoryOption->options, true);
                                                $productOptions = isset($product?->options[$categoryOptionName])
                                                    ? (is_array($product?->options[$categoryOptionName])
                                                        ? $product?->options[$categoryOptionName]
                                                        : json_decode($product?->options[$categoryOptionName], true))
                                                    : [];
                                                $is_required = $categoryOption->isRequired();
                                            @endphp
                                            <label class="form-label">{{ $categoryOptionName }} @if ($is_required)
                                                    <span class="text-danger">*</span>
                                                @endif
                                            </label>
                                            <select
                                                name="options[{{ $categoryOption->id }}]{{ $categoryOption->isMultiple() ? '[]' : '' }}"
                                                class="form-control select2" title="--"
                                                {{ $categoryOption->isMultiple() ? 'multiple' : '' }}
                                                {{ $is_required ? 'required' : '' }}>

                                                @if (!$categoryOption->isRequired())
                                                    <option value="" disabled>--</option>
                                                @endif

                                                @foreach ($options as $option)
                                                    @php
                                                        $selected = false;
                                                        if (!empty($productOptions)) {
                                                            $selected = $categoryOption->isMultiple()
                                                                ? in_array($option, $productOptions, true)
                                                                : $productOptions == $option;
                                                        }
                                                    @endphp
                                                    <option value="{{ $option }}" @selected($selected)>
                                                        {{ $option }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endforeach
                                    <div class="form-group">
                                        <x-admin.form-input id="version" name="version" label="{{ __('Version') }}"
                                            placeholder="{{ __('Enter Version eg:') . ' 1.0.0' }}"
                                            value="{{ old('version', $product?->version) }}" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-input id="demo_link" name="demo_link" label="{{ __('Demo Link') }}"
                                            placeholder="{{ __('Enter Demo Link') }}"
                                            value="{{ old('demo_link', $product?->demo_link) }}" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-input id="tags" name="tags" label="{{ __('Tags') }}"
                                            value="{!! old('tags', $product?->tags) !!}" class="tags"
                                            placeholder="{{ __('Enter Tags') }}" />
                                    </div>
                                    @include('product::inc.file-box')

                                    @if ($setting?->commission_type === 'subscription')
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="regular_buyer_fee">{{ __('Regular License fee') }}
                                                    <code>*</code></label>
                                                <x-admin.form-input type="number" name="regular_license_price"
                                                    id="regular_license_fee"
                                                    value="{{ old('regular_license_price', $product?->regular_price) }}" />
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="extent_license_fee">{{ __('Extended License fee') }}
                                                    <code>*</code></label>
                                                <x-admin.form-input name="extended_license_price"
                                                    type="number" id="extent_license_fee"
                                                    value="{{ old('extended_license_price', $product?->extended_price) }}" />
                                            </div>
                                        </div>
                                    @else
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label for="regular_buyer_fee">{{ __('Regular License fee') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input
                                                        oninput="calculateRegularPrice('{{ $product?->category?->isFeeTypePercentage() }}')"
                                                        type="number" name="regular_license_price" id="regular_license_fee"
                                                        value="{{ old('regular_license_price', $product?->regular_price) }}" />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Buyer fee') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input type="number" id="regular_buyer_fee"
                                                        value="{{ $product?->category?->regular_buyer_fee }}" disabled />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Purchase Price') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input type="number" id="regular_price"
                                                        name="regular_price" value="{{ old('regular_price') }}"
                                                        disabled />
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-4">
                                                <label for="extent_license_fee">{{ __('Extended License fee') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input name="extended_license_price"
                                                        oninput="calculateExtendedPrice('{{ $product?->category?->isFeeTypePercentage() }}')"
                                                        type="number" id="extent_license_fee"
                                                        value="{{ old('extended_license_price', $product?->extended_price) }}" />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Buyer fee') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input type="number" id="extended_buyer_fee"
                                                        value="{{ $product?->category?->extended_buyer_fee }}" disabled />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Purchase Price') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input type="number" id="extended_price"
                                                        name="extended_price" value="{{ old('extended_price') }}"
                                                        disabled />
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="form-group">
                                        <x-admin.form-select name="status" id="status" class="select2"
                                            label="{{ __('Status') }}" required="true">
                                            <x-admin.select-option value="" text="--" />
                                            @foreach (Modules\Product\app\Models\Product::getStatusOptions() as $value => $label)
                                                <x-admin.select-option :selected="$value == old('status', $product?->status)" value="{{ $value }}"
                                                    text="{{ $label }}" />
                                            @endforeach
                                        </x-admin.form-select>
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-switch name="is_best_selling"
                                            label="{{ __('Mark As a Best Selling') }}" :checked="old('is_best_selling', $product?->is_best_selling) == 1" />
                                    </div>

                                    <div class="form-group">
                                        <x-admin.form-switch name="is_trending" label="{{ __('Mark As a Trending') }}"
                                            :checked="old('is_trending', $product?->is_trending) == 1" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-switch name="is_featured" label="{{ __('Mark as a Feature') }}"
                                            :checked="old('is_featured', $product?->is_featured) == 1" />
                                    </div>
                                    <div @class([
                                        'form-group is_featured_at_box',
                                        'd-none' => !old('is_featured', $product?->is_featured),
                                    ])>
                                        <x-admin.form-input :label="__('Featured at')" class="datepicker" id="is_featured_at"
                                            name="is_featured_at"
                                            value="{{ old('is_featured_at', $product?->is_featured_at) }}" />
                                    </div>

                                    <div class="mt-3">
                                        <x-admin.update-button :text="__('Update')" />
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@push('js')
    <script>
        var isFeeTypePercentage = @json($product?->category?->isFeeTypePercentage());
        $(document).ready(function() {
            $('input[name="is_featured"]').on('change', function() {
                if ($(this).is(':checked')) {
                    $('.is_featured_at_box').removeClass('d-none');
                } else {
                    $('.is_featured_at_box').addClass('d-none');
                }
            });
        });
    </script>
    @if ($setting?->commission_type != 'subscription')
        <script src="{{ asset('global/js/product-price-calculate.js') }}?v={{ $setting?->version }}"></script>
    @endif
@endpush
