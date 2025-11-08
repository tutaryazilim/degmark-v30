@extends('admin.master_layout')
@section('title')
    <title>{{ __('Section Settings') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Section Settings') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Section Settings') => '#',
            ]" />

            <div class="section-body">
                <div class="card">
                    <div class="card-body p-0">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active show" id="home-tab" data-bs-toggle="tab" href="#home"
                                    role="tab" aria-controls="home" aria-selected="true">{{ __('Home Sections') }}</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="about-tab" data-bs-toggle="tab" href="#about" role="tab"
                                    aria-controls="about" aria-selected="false">{{ __('About Sections') }}</a>
                            </li>
                        </ul>
                        <div class="tab-content tab-bordered">
                            <div class="tab-pane fade active show" id="home" role="tabpanel"
                                aria-labelledby="home-tab">
                                <div class="row">
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Intro') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->intro_section) type="checkbox" name="intro_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Category') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->category_section) type="checkbox" name="category_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Product') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->product_section) type="checkbox" name="product_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    @if ($setting?->show_all_homepage || in_array($setting?->site_theme, [$themes::TWO->value, $themes::THREE->value]))
                                        <div class="col-md-2 col-sm-4">
                                            <div class="form-group">
                                                <div class="control-label">{{ __('Countdown') }}</div>
                                                <label class="custom-switch mt-2">
                                                    <input @checked($sectionSetting?->countdown_section) type="checkbox"
                                                        name="countdown_section"
                                                        class="custom-switch-input update-section-setting">
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Special Offer') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->special_offer_section) type="checkbox"
                                                    name="special_offer_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Recent Product') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->recent_product_section) type="checkbox"
                                                    name="recent_product_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Mobile App') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->mobile_app_section) type="checkbox"
                                                    name="mobile_app_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    @if ($setting?->show_all_homepage || in_array($setting?->site_theme, [$themes::MAIN->value, $themes::THREE->value]))
                                        <div class="col-md-2 col-sm-4">
                                            <div class="form-group">
                                                <div class="control-label">{{ __('Testimonial') }}</div>
                                                <label class="custom-switch mt-2">
                                                    <input @checked($sectionSetting?->testimonial_section) type="checkbox"
                                                        name="testimonial_section"
                                                        class="custom-switch-input update-section-setting">
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Blog') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->blog_section) type="checkbox" name="blog_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Why Choose Us') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->why_choose_us_section) type="checkbox"
                                                    name="why_choose_us_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    @if ($setting?->show_all_homepage || $setting?->site_theme == $themes::MAIN->value)
                                        <div class="col-md-2 col-sm-4">
                                            <div class="form-group">
                                                <div class="control-label">{{ __('Our Partner') }}</div>
                                                <label class="custom-switch mt-2">
                                                    <input @checked($sectionSetting?->our_partner_section) type="checkbox"
                                                        name="our_partner_section"
                                                        class="custom-switch-input update-section-setting">
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    @endif


                                </div>
                            </div>
                            <div class="tab-pane fade" id="about" role="tabpanel" aria-labelledby="about-tab">
                                <div class="row">
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Our Team') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->our_team_about_section) type="checkbox"
                                                    name="our_team_about_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Why Choose Us') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->why_choose_us_about_section) type="checkbox"
                                                    name="why_choose_us_about_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Testimonial') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->testimonial_about_section) type="checkbox"
                                                    name="testimonial_about_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Mobile App') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->mobile_app_about_section) type="checkbox"
                                                    name="mobile_app_about_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Our Partner') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->partner_about_section) type="checkbox"
                                                    name="partner_about_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-sm-4">
                                        <div class="form-group">
                                            <div class="control-label">{{ __('Blog') }}</div>
                                            <label class="custom-switch mt-2">
                                                <input @checked($sectionSetting?->blog_about_section) type="checkbox"
                                                    name="blog_about_section"
                                                    class="custom-switch-input update-section-setting">
                                                <span class="custom-switch-indicator"></span>
                                            </label>
                                        </div>
                                    </div>


                                </div>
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
        $(document).on('click', '.update-section-setting', function() {
            var section_name = $(this).attr('name');
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}',
                    section_name: section_name
                },
                url: "{{ route('admin.section-setting.update') }}",
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(err) {
                    if (err.responseJSON && err.responseJSON.message) {
                        toastr.error(err.responseJSON.message);
                    } else {
                        toastr.error("{{ __('Something went wrong, please try again') }}");
                    }
                }
            });

        });
    </script>
@endpush
