@extends('admin.master_layout')
@section('title')
    <title>{{ __('Create Category Option') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Create Category Option') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Category Options') => route('admin.category-options.index'),
                __('Create Category Option') => '#',
            ]" />
            <div class="section-body">
                <form class="row" action="{{ route('admin.category-options.store') }}" method="POST">
                    @csrf
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Create Category Option')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.category-options.index')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group">
                                        <x-admin.form-switch name="is_required" value="{{old('is_required',1)}}" label="{{ __('Required') }}" :checked="old('is_required',1) != 0" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <x-admin.form-select name="product_category_id" class="select2"
                                            label="{{ __('Category') }}" required="true">
                                            <x-admin.select-option value="" text="{{ __('Select Category') }}" />
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('product_category_id') == $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </x-admin.form-select>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <x-admin.form-select name="type" class="select2" label="{{ __('Type') }}"
                                            required="true">
                                            @foreach (\Modules\Product\app\Models\ProductCategoryOption::getFileTypeOptions() as $key => $value)
                                                <option value="{{ $key }}" @selected(old('type') == $key)>
                                                    {{ $value }}
                                                </option>
                                            @endforeach
                                        </x-admin.form-select>
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-input name="name" label="{{ __('Name') }}"
                                            value="{{ old('name') }}" required="true" />
                                    </div>
                                    <label>{{ __('Options') }} <code>*</code></label>
                                    <div class="form-group" id="options-container">
                                        <div class="input-group">
                                            <x-admin.form-input name="options[]" value="{{ old('options.0') }}" />
                                            <button type="button" class="btn btn-success add-option"><i
                                                    class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <x-admin.form-switch name="status" value="{{old('status',1)}}" label="{{ __('Status') }}" :checked="old('status',1) != 0" />
                                    </div>
                                    <div class="col-md-12">
                                        <x-admin.save-button :text="__('Save')" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>

    <div id="new_option" class="d-none">
        <div class="input-group mt-2">
            <x-admin.form-input name="options[]" />
            <button type="button" class="btn btn-danger remove-option"><i class="fas fa-times"></i></button>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(function() {
            var newOption = $('#new_option').html()
            $(document).on("click", ".add-option", function() {
                $("#options-container").append(newOption);
            });
            $(document).on("click", ".remove-option", function() {
                $(this).closest(".input-group").remove();
            });
        });
    </script>
@endpush
