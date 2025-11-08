@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Testimonial') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Edit Testimonial') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Testimonials') => route('admin.testimonial.index'),
                __('Edit Testimonial') => '#',
            ]" />
            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Edit Testimonial')" />
                                <div>
                                    <x-admin.back-button :href="route('admin.testimonial.index')" />
                                </div>
                            </div>
                            <div class="card-body">
                                <form
                                    action="{{ route('admin.testimonial.update', $testimonial->id) }}"
                                    enctype="multipart/form-data" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <x-admin.form-input id="name"  name="name" label="{{ __('Name') }}" placeholder="{{ __('Enter Name') }}" value="{{ old('name', $testimonial->name) }}" required="true"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <x-admin.form-input id="designation"  name="designation" label="{{ __('Designation') }}" placeholder="{{ __('Enter Designation') }}" value="{{ old('designation', $testimonial->designation) }}" required="true"/>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <x-admin.form-textarea data-translate="true" id="comment" name="comment" label="{{ __('Comment') }}" placeholder="{{ __('Enter Comment') }}" value="{{ old('comment', $testimonial->comment) }}" maxlength="5000" required="true" />
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <x-admin.form-input type="number" id="rating"  min="1" max="5"  name="rating" label="{{ __('Rating') }}" placeholder="{{ __('Enter Rating') }}" value="{{ old('rating', $testimonial->rating) }}"  required="true"/>
                                            </div>
                                        </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <x-admin.form-image-preview label="Image" :image="$testimonial->image" required="0"/>
                                                </div>
                                            </div>
                                        <div class="col-md-12">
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
        $.uploadPreview({
            input_field: "#image-upload",
            preview_box: "#image-preview",
            label_field: "#image-label",
            label_default: "{{ __('Choose Image') }}",
            label_selected: "{{ __('Change Image') }}",
            no_label: false,
            success_callback: null
        });
    </script>
@endpush
