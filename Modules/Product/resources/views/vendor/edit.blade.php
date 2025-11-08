@extends('frontend.layouts.master')

@section('meta_title', __('Edit Product'))
@section('meta_description', __('Edit Product'))


@section('contents')
    <section class="upload_product_info pt_190">
        <div class="container wow fadeInUp" data-wow-duration="1s">
            <h3>{{ __('Update Product') }} </h3>
            <form action="{{ route('vendor.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
                class="upload_product_form">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Title') }}*</label>
                            <input type="text" id="title" name="title" value="{{ old('title', $product->title) }}">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label for="description">{{ __('Description') }}*</label>
                            <textarea class="summernote" id="description" name="description" rows="8">{!! old('description', $product->description) !!}</textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Category') }}*</label>
                            <select class="select_js" disabled>
                                <option value="{{ $category?->slug }}">{{ $category?->name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Sub Category') }}*</label>
                            <select class="select_js" disabled>
                                <option value="{{ $product?->subCategory?->slug }}">{{ $product?->subCategory?->name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    @foreach ($category->categoryOptions as $categoryOption)
                        <div class="col-12">
                            <div class="upload_form_input">
                                @php
                                    $categoryOptionName = $categoryOption->name;
                                    $options = is_array($categoryOption->options)
                                        ? $categoryOption->options
                                        : json_decode($categoryOption->options, true);
                                    $productOptions = isset($product->options[$categoryOptionName])
                                        ? (is_array($product->options[$categoryOptionName])
                                            ? $product->options[$categoryOptionName]
                                            : json_decode($product->options[$categoryOptionName], true))
                                        : [];
                                    $is_required = $categoryOption->isRequired();
                                @endphp
                                <label>{{ $categoryOption->name }} @if ($is_required)
                                        *
                                    @endif </label>
                                <select
                                    name="options[{{ $categoryOption->id }}]{{ $categoryOption->isMultiple() ? '[]' : '' }}"
                                    class="form-select select2" title="--"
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

                        </div>
                    @endforeach
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Version') }}</label>
                            <input type="text" id="version" name="version" placeholder="1.0.0"
                                value="{{ old('version', $product->version) }}">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Demo Link') }}</label>
                            <input type="url" id="demo_link" name="demo_link"
                                value="{{ old('demo_link', $product->demo_link) }}">
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="upload_form_input">
                            <label>{{ __('Tags') }}* ({{ 'Press the comma for new tag' }})</label>
                            <input type="text" class="tags" id="tags" name="tags"
                                value="{{ old('tags', $product?->tags) }}">
                        </div>
                    </div>

                    @include('product::vendor.inc.file-box')

                    @if ($setting?->commission_type === 'subscription')
                        <div class="col-md-6">
                            <div class="upload_form_input">
                                <label for="regular_license_price">{{ __('Regular License Fee') }}*</label>
                                <input type="number" id="regular_license_fee"
                                    name="regular_license_price"
                                    value="{{ old('regular_license_price', $product->regular_price) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="upload_form_input">
                                <label for="extended_license_price">{{ __('Extended License Fee') }}*</label>
                                <input type="number" id="extent_license_fee"
                                    name="extended_license_price"
                                    value="{{ old('extended_license_price', $product->extended_price) }}">
                            </div>

                        </div>
                    @else
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="regular_license_price">{{ __('Regular License Fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control"
                                        oninput="calculateRegularPrice('{{ $product?->category?->isFeeTypePercentage() }}')"
                                        id="regular_license_fee" name="regular_license_price"
                                        value="{{ old('regular_license_price', $product->regular_price) }}">
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="regular_buyer_fee">{{ __('Buyer fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="regular_buyer_fee"
                                        name="regular_buyer_fee" value="{{ $product?->category?->regular_buyer_fee }}"
                                        disabled>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="regular_price">{{ __('Purchase Price') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="regular_price" name="regular_price"
                                        value="{{ old('regular_price') }}" disabled>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="extended_license_price">{{ __('Extended License Fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control"
                                        oninput="calculateExtendedPrice('{{ $product?->category?->isFeeTypePercentage() }}')"
                                        id="extent_license_fee" name="extended_license_price"
                                        value="{{ old('extended_license_price', $product->extended_price) }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="extended_buyer_fee">{{ __('Buyer fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="extended_buyer_fee"
                                        name="extended_buyer_fee" value="{{ $product?->category?->extended_buyer_fee }}"
                                        disabled>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="extended_price">{{ __('Purchase Price') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $product?->category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="extended_price" name="extended_price"
                                        value="{{ old('extended_price') }}" disabled>
                                </div>
                            </div>

                        </div>
                    @endif

                    @if ($setting->updating_require_review)
                        <div class="col-12">
                            <div class="upload_form_input">
                                <label>{{ __('Message For Reviewer') }}</label>
                                <textarea rows="5" name="message">{{ old('message') }}</textarea>
                            </div>
                        </div>
                    @endif
                    <div class="col-12">
                        <div class="upload_form_input">
                            <ul class="d-flex flex-wrap mt_15">
                                <li><button class="common_btn upload" type="submit">{{ __('upload Product') }}</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endsection
@if ($setting?->commission_type != 'subscription')
    @push('frontend_js')
        <script>
            var isFeeTypePercentage = @json($product?->category?->isFeeTypePercentage());
        </script>
        <script src="{{ asset('global/js/product-price-calculate.js') }}?v={{ $setting?->version }}"></script>
    @endpush
@endif
