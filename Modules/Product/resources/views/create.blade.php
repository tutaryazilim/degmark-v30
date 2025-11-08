@extends('admin.master_layout')
@section('title')
    <title>
        {{ __('Create Product') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Create Product') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Products') => route('admin.products.index'),
                __('Create Product') => '#',
            ]" />
            <div class="section-body">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="text-end mb-3">
                            <x-admin.back-button :href="route('admin.products.index')" />
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.products.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="form-group">
                                        <x-admin.form-input id="title" name="title" label="{{ __('Title') }}"
                                            placeholder="{{ __('Enter Title') }}" value="{{ old('title') }}"
                                            required="true" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-editor id="description" name="description"
                                            label="{{ __('Description') }}" value="{!! old('description') !!}"
                                            required="true" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-input type="hidden" name="product_category_id"
                                            value="{{ $category->slug }}" required="true" />
                                        <x-admin.form-select label="{{ __('Category') }}" disabled>
                                            <x-admin.select-option selected value="{{ $category->slug }}"
                                                text="{{ $category->name }}" />
                                        </x-admin.form-select>
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-select name="product_sub_category_id" id="product_sub_category_id"
                                            class="select2" label="{{ __('Sub Category') }}" required="true">
                                            <x-admin.select-option value="" text="--" />
                                            @foreach ($category->subCategories as $sub_category)
                                                <x-admin.select-option :selected="$sub_category->id == old('product_sub_category_id')" value="{{ $sub_category->slug }}"
                                                    text="{{ $sub_category->name }}" />
                                            @endforeach
                                        </x-admin.form-select>
                                    </div>

                                    @foreach ($category->categoryOptions as $categoryOption)
                                        <div class="form-group">
                                            @php
                                                $options = is_array($categoryOption->options)
                                                    ? $categoryOption->options
                                                    : json_decode($categoryOption->options, true);
                                                $is_required = $categoryOption->isRequired();
                                            @endphp
                                            <label class="form-label">{{ $categoryOption->name }} @if ($is_required)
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
                                                        if ($categoryOption->isMultiple()) {
                                                            $selected = old("options.{$categoryOption->id}")
                                                                ? in_array(
                                                                    $option,
                                                                    old("options.{$categoryOption->id}"),
                                                                )
                                                                : false;
                                                        } else {
                                                            $selected = old("options.{$categoryOption->id}") == $option;
                                                        }
                                                    @endphp
                                                    <option value="{{ $option }}" @selected($selected)>
                                                        {{ $option }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endforeach
                                    <div class="form-group">
                                        <x-admin.form-input id="version" name="version" label="{{ __('Version') }}"
                                            placeholder="{{ __('Enter Version eg:') . ' 1.0.0' }}"
                                            value="{{ old('version') }}" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-input type="url" id="demo_link" name="demo_link"
                                            label="{{ __('Demo Link') }}" placeholder="{{ __('Enter Demo Link') }}"
                                            value="{{ old('demo_link') }}" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-input id="tags" name="tags" label="{{ __('Tags') }}"
                                            value="{!! old('tags') !!}" class="tags"
                                            placeholder="{{ __('Enter Tags') }}" />
                                    </div>

                                    @include('product::inc.file-box')

                                    @if ($setting?->commission_type === 'subscription')
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <label for="regular_buyer_fee">{{ __('Regular License fee') }}
                                                    <code>*</code></label>
                                                <x-admin.form-input
                                                    type="number" name="regular_license_price" id="regular_license_fee"
                                                    value="{{ old('regular_license_price') }}" />
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="extent_license_fee">{{ __('Extended License fee') }}
                                                    <code>*</code></label>
                                                <x-admin.form-input name="extended_license_price"
                                                    type="number" id="extent_license_fee"
                                                    value="{{ old('extended_license_price') }}" />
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
                                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input
                                                        oninput="calculateRegularPrice('{{ $category?->isFeeTypePercentage() }}')"
                                                        type="number" name="regular_license_price" id="regular_license_fee"
                                                        value="{{ old('regular_license_price') }}" />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="regular_buyer_fee">{{ __('Buyer fee') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input type="number" id="regular_buyer_fee"
                                                        value="{{ $category?->regular_buyer_fee }}" disabled />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Purchase Price') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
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
                                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input name="extended_license_price"
                                                        oninput="calculateExtendedPrice('{{ $category?->isFeeTypePercentage() }}')"
                                                        type="number" id="extent_license_fee"
                                                        value="{{ old('extended_license_price') }}" />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Buyer fee') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                                    </div>
                                                    <x-admin.form-input type="number" id="extended_buyer_fee"
                                                        value="{{ $category?->extended_buyer_fee }}" disabled />
                                                </div>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label for="extended_buyer_fee">{{ __('Purchase Price') }}
                                                    <code>*</code></label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span
                                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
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
                                                <x-admin.select-option :selected="$value == old('status')" value="{{ $value }}"
                                                    text="{{ $label }}" />
                                            @endforeach
                                        </x-admin.form-select>
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-switch name="is_best_selling"
                                            label="{{ __('Mark As a Best Selling') }}" :checked="old('is_best_selling') == 1" />
                                    </div>

                                    <div class="form-group">
                                        <x-admin.form-switch name="is_trending" label="{{ __('Mark As a Trending') }}"
                                            :checked="old('is_trending') == 1" />
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-switch name="is_featured" label="{{ __('Mark as a Feature') }}"
                                            :checked="old('is_featured') == 1" />
                                    </div>
                                    <div @class([
                                        'form-group is_featured_at_box',
                                        'd-none' => !old('is_featured'),
                                    ])>
                                        <x-admin.form-input :label="__('Featured at')" class="datepicker" id="is_featured_at"
                                            name="is_featured_at" value="{{ old('is_featured_at') }}" />
                                    </div>

                                    <div class="mt-3">
                                        <x-admin.save-button :text="__('Save')" />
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
        var isFeeTypePercentage = @json($category?->isFeeTypePercentage());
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
