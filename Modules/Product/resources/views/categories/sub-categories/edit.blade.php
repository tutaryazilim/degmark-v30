@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Sub Category') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Edit Sub Category') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Sub Categories') => route('admin.sub-categories.index'),
                __('Edit Sub Category') => '#',
            ]" />
            <div class="section-body">
                <form action="{{ route('admin.sub-categories.update',$subCategory?->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card">
                        <div class="card-header d-flex justify-content-between">
                            <x-admin.form-title :text="__('Edit Sub Category')" />
                            <div>
                                <x-admin.back-button :href="route('admin.sub-categories.index')" />
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <x-admin.form-input id="name" name="name" label="{{ __('Name') }}"
                                        value="{{ old('name',$subCategory?->name) }}" required="true" />
                                </div>
                                <div class="form-group col-md-6">
                                    <x-admin.form-select id="product_category_id" class="select2"
                                        label="{{ __('Category') }}" required="true" disabled>
                                        <x-admin.select-option value="" text="{{ __('Select Category') }}" />
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}" @selected(old('product_category_id',$subCategory?->product_category_id) == $category->id)>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </x-admin.form-select>
                                </div>
                                <div class="form-group">
                                    <x-admin.form-input id="seo_title" name="seo_title" label="{{ __('SEO Title') }}"
                                        value="{{ old('seo_title',$subCategory?->seo_title) }}" />
                                </div>
                                <div class="form-group">
                                    <x-admin.form-textarea id="seo_description" name="seo_description"
                                        label="{{ __('SEO Description') }}" value="{{ old('seo_description',$subCategory?->seo_description) }}"
                                        maxlength="2000" />
                                </div>
                                <div class="form-group">
                                    <x-admin.form-switch name="status" label="{{ __('Status') }}" :checked="old('status',$subCategory?->status) == 1" />
                                </div>
                                <div class="col-md-12">
                                    <x-admin.update-button :text="__('Update')" />
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection
