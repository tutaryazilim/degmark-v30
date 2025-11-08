@extends('frontend.layouts.master')

@section('meta_title', __('Create Product'))
@section('meta_description', __('Create Product'))


@section('contents')
    <section class="upload_product_info pt_190">
        <div class="container wow fadeInUp" data-wow-duration="1s">
            <h3>{{ __('Upload Product') }} </h3>
            <form action="{{ route('vendor.products.store') }}" method="POST" enctype="multipart/form-data"
                class="upload_product_form">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Title') }}*</label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label for="description">{{ __('Description') }}*</label>
                            <textarea class="summernote" id="description" name="description" rows="8">{!! old('description') !!}</textarea>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Category') }}*</label>
                            <input type="text" value="{{ $category->slug }}" disabled>
                            <input type="hidden" name="product_category_id" value="{{ $category->slug }}" required="true">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label for="product_sub_category_id">{{ __('Sub Category') }}*</label>
                            <select class="select_js" id="product_sub_category_id" name="product_sub_category_id">
                                <option value="">{{ __('Sub Category') }}</option>
                                @foreach ($category->subCategories as $sub_category)
                                    <option @selected(old('product_sub_category_id') == $sub_category->slug) value="{{ $sub_category->slug }}">
                                        {{ $sub_category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @foreach ($category->categoryOptions as $categoryOption)
                        <div class="col-12">
                            <div class="upload_form_input">
                                @php
                                    $options = is_array($categoryOption->options)
                                        ? $categoryOption->options
                                        : json_decode($categoryOption->options, true);
                                    $is_required = $categoryOption->isRequired();
                                @endphp
                                <label>{{ $categoryOption->name }} @if ($is_required)
                                        *
                                    @endif </label>
                                <select class="form-select select2"
                                    name="options[{{ $categoryOption->id }}]{{ $categoryOption->isMultiple() ? '[]' : '' }}"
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
                                                    ? in_array($option, old("options.{$categoryOption->id}"))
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
                        </div>
                    @endforeach
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Version') }}</label>
                            <input type="text" id="version" name="version" placeholder="1.0.0" value="{{ old('version') }}">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="upload_form_input">
                            <label>{{ __('Demo Link') }}</label>
                            <input type="url" id="demo_link" name="demo_link" value="{{ old('demo_link') }}">
                        </div>
                    </div>
                    <div class="col-12 mt-3">
                        <div class="upload_form_input">
                            <label>{{ __('Tags') }}* ({{ 'Press the comma for new tag' }})</label>
                            <input type="text" class="tags" name="tags" value="{{ old('tags') }}">
                        </div>
                    </div>

                    @include('product::vendor.inc.file-box')

                    @if ($setting?->commission_type === 'subscription')
                        <div class="col-md-6">
                            <div class="upload_form_input">
                                <label for="regular_license_price">{{ __('Regular License Fee') }}*</label>
                                <input type="number" id="regular_license_fee"
                                    name="regular_license_price" value="{{ old('regular_license_price') }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="upload_form_input">
                                <label for="extended_license_price">{{ __('Extended License Fee') }}*</label>
                                <input type="number" id="extent_license_fee"
                                    name="extended_license_price" value="{{ old('extended_license_price') }}">
                            </div>
                        </div>
                    @else
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="regular_license_price">{{ __('Regular License Fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" oninput="calculateRegularPrice()"
                                        id="regular_license_fee" name="regular_license_price"
                                        value="{{ old('regular_license_price') }}">
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="regular_buyer_fee">{{ __('Buyer fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="regular_buyer_fee"
                                        name="regular_buyer_fee" value="{{ $category?->regular_buyer_fee }}" disabled>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="regular_price">{{ __('Purchase Price') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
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
                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" oninput="calculateExtendedPrice()"
                                        id="extent_license_fee" name="extended_license_price"
                                        value="{{ old('extended_license_price') }}">
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="extended_buyer_fee">{{ __('Buyer fee') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="extended_buyer_fee"
                                        name="extended_buyer_fee" value="{{ $category?->extended_buyer_fee }}" disabled>
                                </div>
                            </div>

                        </div>
                        <div class="col-md-4">
                            <div class="upload_form_input">
                                <label for="extended_price">{{ __('Purchase Price') }}*</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span
                                            class="input-group-text">{{ $category?->isFeeTypeAmount() ? session('currency_icon', "$") : '%' }}</span>
                                    </div>
                                    <input type="number" class="form-control" id="extended_price" name="extended_price"
                                        value="{{ old('extended_price') }}" disabled>
                                </div>
                            </div>

                        </div>
                    @endif
                    @if ($setting->adding_require_review)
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
            var isFeeTypePercentage = @json($category?->isFeeTypePercentage());
        </script>
        <script src="{{ asset('global/js/product-price-calculate.js') }}?v={{ $setting?->version }}"></script>
    @endpush
@endif
