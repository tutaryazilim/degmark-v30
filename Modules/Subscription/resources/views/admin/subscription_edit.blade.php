@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Plan') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Edit Plan') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Subscription Plan') => route('admin.subscription-plan.index'),
                __('Edit Plan') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Edit Plan')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.subscription-plan.index')" />
                                </div>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('admin.subscription-plan.update', $subscription_plan->id) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <x-admin.form-image-preview name="icon" :image="$subscription_plan->icon" required="0" />
                                        </div>

                                        <div class="form-group col-md-6">
                                            <x-admin.form-input id="plan_name" name="plan_name"
                                                label="{{ __('Plan Name') }}" placeholder="{{ __('Enter Plan Name') }}"
                                                value="{{ old('plan_name', $subscription_plan->plan_name) }}"
                                                required="true" />
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="">{{ __('Plan Price') }} <code>*</code> <span
                                                    data-toggle="tooltip" data-placement="top" class="fa fa-info-circle"
                                                    title="{{ __('Set the price to 0 for free plans') }}">
                                            </label>
                                            <x-admin.form-input id="plan_price" name="plan_price"
                                                placeholder="{{ __('Enter Plan Price') }}"
                                                value="{{ old('plan_price', $subscription_plan->plan_price) }}"
                                                type="number" required="true" />
                                        </div>

                                        <div class="form-group col-md-6">
                                            <x-admin.form-input id="serial" name="serial" label="{{ __('Serial') }}"
                                                placeholder="{{ __('Enter Serial') }}"
                                                value="{{ old('serial', $subscription_plan->serial) }}" type="number"
                                                required="true" />
                                        </div>

                                        <div class="form-group col-md-6">
                                            <x-admin.form-input type="number" id="upload_products" name="upload_products"
                                                label="{{ __('How many product upload') }}"
                                                placeholder="{{ __('Enter How many product upload') }}"
                                                value="{{ old('upload_products', $subscription_plan->upload_products) }}" required="true"/>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <x-admin.form-input type="number" id="featured_product_limit"
                                                name="featured_product_limit" label="{{ __('Featured Product Limit') }}"
                                                placeholder="{{ __('Enter Featured Product Limit') }}"
                                                value="{{ old('featured_product_limit', $subscription_plan->featured_product_limit) }}"
                                                required="true" />
                                        </div>

                                        <div class="form-group col-md-6">
                                            <x-admin.form-input type="number" id="feature_duration_days"
                                                name="feature_duration_days" label="{{ __('Feature Duration (in Days)') }}"
                                                placeholder="{{ __('Enter Feature Duration (in Days)') }}"
                                                value="{{ old('feature_duration_days', $subscription_plan->feature_duration_days) }}"
                                                required="true" />
                                        </div>

                                        <div class="form-group col-md-12">
                                            <x-admin.form-switch name="status" label="{{ __('Status') }}"
                                                :checked="old('status', $subscription_plan->status) == 1" />
                                        </div>

                                        <div class="form-group col-md-12">
                                            <x-admin.update-button :text="__('Update')" />
                                        </div>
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
    <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
    <script>
        "use strict";
        $(document).ready(function() {
            $.uploadPreview({
                input_field: "#image-upload",
                preview_box: "#image-preview",
                label_field: "#image-label",
                label_default: "{{ __('Choose Image') }}",
                label_selected: "{{ __('Change Image') }}",
                no_label: false,
                success_callback: null
            });
        });
    </script>
@endpush
