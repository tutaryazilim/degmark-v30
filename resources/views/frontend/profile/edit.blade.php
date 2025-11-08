<x-frontend.dashboard-master-layout :title="__('Edit Account')">
    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_profile wsus__dashboard_profile_avatar">
            <div class="img">
                <img id="profile_img"
                    src="{{ !empty($user?->image) ? asset($user?->image) : asset($setting?->default_avatar) }}"
                    alt="{{ $user?->name }}" class="img-fluid w-100">
                <label for="profile_photo">
                    <i class="far fa-camera"></i>
                </label>
                <form id="update_profile_image" action="{{ route('update.account-image') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="file" id="profile_photo" name="image" hidden>
                </form>
            </div>
            <div class="text">
                <h6>{{ __('Your avatar') }}</h6>
                <p>{{ __('The avatar picture may not be greater than 512 kilobytes.') }}</p>
            </div>
        </div>
        @php
            $tab = request('tab', 'account');
        @endphp
        <ul class="nav nav-pills profile_edit_tab" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $tab == 'account' ? 'active' : '' }}" id="pills-home-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab"
                    aria-controls="pills-home"
                    aria-selected="{{ $tab == 'account' ? 'true' : 'false' }}">{{ __('Account') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $tab == 'social' ? 'active' : '' }}" id="pills-social-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-social" type="button" role="tab"
                    aria-controls="pills-social"
                    aria-selected="{{ $tab == 'social' ? 'true' : 'false' }}">{{ __('Social Media') }}</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link {{ $tab == 'password' ? 'active' : '' }}" id="pills-password-tab"
                    data-bs-toggle="pill" data-bs-target="#pills-password" type="button" role="tab"
                    aria-controls="pills-password"
                    aria-selected="{{ $tab == 'password' ? 'true' : 'false' }}">{{ __('Update Password') }}</button>
            </li>
            @if ($setting?->kyc_status)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $tab == 'kyc' ? 'active' : '' }}" id="pills-profile-tab"
                        data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab"
                        aria-controls="pills-profile"
                        aria-selected="{{ $tab == 'kyc' ? 'true' : 'false' }}">{{ __('KYC Verification') }}</button>
                </li>
            @endif
        </ul>
        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade {{ $tab == 'account' ? 'show active' : '' }}" id="pills-home" role="tabpanel"
                aria-labelledby="pills-home-tab" tabindex="0">
                <div class="wsus__dashboard_contant_top">
                    <div class="wsus__dashboard_heading">
                        <h5>{{ __('Update Your Information') }}</h5>
                    </div>
                </div>
                <form action="{{ route('account.update') }}" class="wsus__dashboard_profile_update" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Name') }}*</label>
                                <input type="text" placeholder="{{ __('Name') }}"
                                    value="{{ old('name', $user?->name) }}" name="name">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Username') }}</label>
                                <input type="text" disabled value="{{ $user?->username }}">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Designation') }}*</label>
                                <input type="text" placeholder="{{ __('Designation') }}"
                                    value="{{ old('designation', $user?->designation) }}" name="designation">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Phone') }}*</label>
                                <input type="text" placeholder="{{ __('Phone') }}"
                                    value="{{ old('phone', $user?->phone) }}" name="phone">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Email') }}*</label>
                                <input type="email" placeholder="{{ __('Email') }}"
                                    value="{{ old('email', $user?->email) }}" name="email">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Gender') }}*</label>
                                <select class="select_js" name="gender">
                                    <option value="" disabled>{{ __('Select Gender') }}</option>
                                    <option value="male" @selected(old('gender', strtolower($user?->gender)) == 'male')>{{ __('Male') }}</option>
                                    <option value="female" @selected(old('gender', strtolower($user?->gender)) == 'female')>{{ __('Female') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Country') }}*</label>
                                <select class="select_js" name="country_id" id="country_id">
                                    <option value="">{{ __('Select Country') }}</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}" @selected(old('country_id', $user?->country_id) == $country->id)>
                                            {{ $country->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('State') }}*</label>
                                <select class="select_js" name="state_id" id="state_id"
                                    data-default="{{ __('Select State') }}">
                                    <option value="">{{ __('Select State') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('City') }}*</label>
                                <select class="select_js" name="city_id" id="city_id"
                                    data-default="{{ __('Select City') }}">
                                    <option value="">{{ __('Select City') }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Zip Code') }}*</label>
                                <input name="zip_code" type="text"
                                    value="{{ old('zip_code', $user?->zip_code) }}">
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Address') }}*</label>
                                <textarea rows="2" placeholder="{{ __('Address') }}" name="address">{{ old('address', $user?->address) }}</textarea>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('About Me') }}*</label>
                                <textarea class="summernote" rows="7" name="about_me">{!! clean(old('about_me', $user?->about_me)) !!}</textarea>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('My Skill') }}*</label>
                                <textarea class="summernote" rows="7" name="my_skill">{!! clean(old('my_skill', $user?->my_skill)) !!}</textarea>
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_btn">
                                <button type="submit" class="common_btn">{{ __('Update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade {{ $tab == 'social' ? 'show active' : '' }}" id="pills-social" role="tabpanel"
                aria-labelledby="pills-social-tab" tabindex="0">
                <div class="wsus__dashboard_contant_top">
                    <div class="wsus__dashboard_heading">
                        <h5>{{ __('Update Social Media') }}</h5>
                    </div>
                </div>
                <form action="{{ route('account.social.update') }}" class="wsus__dashboard_profile_update"
                    method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="row">
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Facebook') }}</label>
                                <input type="url" placeholder="{{ __('Facebook') }}"
                                    value="{{ old('facebook', $user?->facebook) }}" name="facebook">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Pinterest') }}</label>
                                <input type="url" placeholder="{{ __('Pinterest') }}"
                                    value="{{ old('pinterest', $user?->pinterest) }}" name="pinterest">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Dribbble') }}</label>
                                <input type="url" placeholder="{{ __('Dribbble') }}"
                                    value="{{ old('dribbble', $user?->dribbble) }}" name="dribbble">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Twitter') }}</label>
                                <input type="url" placeholder="{{ __('Twitter') }}"
                                    value="{{ old('twitter', $user?->twitter) }}" name="twitter">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('LinkedIn') }}</label>
                                <input type="url" placeholder="{{ __('LinkedIn') }}"
                                    value="{{ old('linkedIn', $user?->linkedIn) }}" name="linkedIn">
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_btn">
                                <button type="submit" class="common_btn">{{ __('Update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade {{ $tab == 'password' ? 'show active' : '' }}" id="pills-password"
                role="tabpanel" aria-labelledby="pills-password-tab" tabindex="0">
                <div class="wsus__dashboard_contant_top">
                    <div class="wsus__dashboard_heading">
                        <h5>{{ __('Update Password') }}</h5>
                    </div>
                </div>
                <form action="{{ route('update.account-password') }}" class="wsus__dashboard_profile_update"
                    method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Current Password') }}*</label>
                                <input type="password" placeholder="{{ __('Current Password') }}"
                                    name="current_password">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('New Password') }}*</label>
                                <input type="password" placeholder="{{ __('New Password') }}" name="password">
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="wsus__dashboard_profile_update_info">
                                <label>{{ __('Confirm Password') }}*</label>
                                <input type="password" placeholder="{{ __('Confirm Password') }}"
                                    name="password_confirmation">
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="wsus__dashboard_profile_update_btn">
                                <button type="submit" class="common_btn">{{ __('Update') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            @if ($setting?->kyc_status)
                <div class="tab-pane fade {{ $tab == 'kyc' ? 'show active' : '' }}" id="pills-profile"
                    role="tabpanel" aria-labelledby="pills-profile-tab" tabindex="0">
                    <div class="row justify-content-center">
                        @if ($user?->kyc_verify || $user?->isKycApproved())
                            <div class="col-md-9">
                                <div class="d-flex flex-column align-items-center py-5">
                                    <img class="kyc-verify-img" width="64px"
                                        src="{{ asset('uploads/website-images/verified.png') }}" alt="verified">
                                    <h5 class="text-center mt-2">{{ __('Verification Completed') }}</h5>
                                    <p class="text-center mt-2">
                                        {{ __('Your KYC verification has been successfully approved! You now have full access to our platform without any restrictions. Thank you for completing the verification process') }}
                                    </p>
                                </div>
                            </div>
                        @elseif ($user?->isKycPending())
                            <div class="col-md-9">
                                <div class="d-flex flex-column align-items-center py-5">
                                    <img class="kyc-verify-img" width="64px"
                                        src="{{ asset('uploads/website-images/verified-pending.png') }}"
                                        alt="pending">
                                    <h5 class="text-center mt-2">{{ __('Verification Pending') }}</h5>
                                    <p class="text-center mt-2">
                                        {{ __('Your KYC verification is currently under review. Please allow some time for our team to process your submission. You will be notified once the verification is complete.') }}
                                    </p>
                                </div>
                            </div>
                        @else
                            @if ($user?->isKycRejected())
                                <div class="col-md-9">
                                    <div class="d-flex flex-column align-items-center py-5">
                                        <img class="kyc-verify-img" width="64px"
                                            src="{{ asset('uploads/website-images/verified-rejected.png') }}"
                                            alt="rejected">
                                        <h5 class="text-center mt-2">{{ __('Verification Rejected') }}</h5>
                                        <p class="text-center mt-2">
                                            {{ __('Your KYC verification has been rejected. Please review the provided information and resubmit your documents for verification.') }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                            <form action="{{ route('submit.account-kyc') }}"
                                class="wsus__dashboard_profile_update kyc-verify-form col-12" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="wsus__dashboard_profile_update_info">
                                            <label>{{ __('ID Type') }}*</label>
                                            <select class="select_js" name="document_type" id="id_type">
                                                @foreach (Modules\Kyc\app\Models\KycVerification::getVerificationTypes() as $key => $value)
                                                    <option value="{{ $key }}" @selected(old('document_type') == $key)>
                                                        {{ $value }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xl-6 national_id_box">
                                        <div class="wsus__dashboard_profile_update_info">
                                            <label>{{ __('National ID Number') }}*</label>
                                            <input type="text" placeholder="{{ __('National ID Number') }}"
                                                name="national_id_number">
                                        </div>
                                    </div>
                                    <div class="col-xl-6 d-none passport_box">
                                        <div class="wsus__dashboard_profile_update_info">
                                            <label>{{ __('Passport Number') }}*</label>
                                            <input type="text" placeholder="{{ __('Passport Number') }}"
                                                name="passport_number">
                                        </div>
                                    </div>
                                </div>
                                <div class="row national_id_box">
                                    <div class="col-xl-6">
                                        <div class="wsus__dashboard_profile_update_info">
                                            <label for="kyc_front_image" class="d-block">
                                                <span class="mb-2 d-block">{{ __('ID Front Image') }}*</span>
                                                <img src="{{ asset($setting?->kyc_front_image) }}"
                                                    alt="{{ __('ID Front Image') }}">
                                            </label>
                                            <input id="kyc_front_image" type="file"
                                                accept="image/png, image/jpeg, image/jpg" name="kyc_front_image">
                                        </div>
                                    </div>
                                    <div class="col-xl-6">
                                        <div class="wsus__dashboard_profile_update_info">
                                            <label for="kyc_back_image" class="d-block">
                                                <span class="mb-2 d-block">{{ __('ID Back Image') }}*</span>
                                                <img src="{{ asset($setting?->kyc_back_image) }}"
                                                    alt="{{ __('ID Back Image') }}">
                                            </label>
                                            <input id="kyc_back_image" type="file"
                                                accept="image/png, image/jpeg, image/jpg" name="kyc_back_image">
                                        </div>
                                    </div>
                                </div>
                                <div class="row d-none passport_box">
                                    <div class="col-xl-6">
                                        <div class="wsus__dashboard_profile_update_info">
                                            <label for="kyc_passport_image" class="d-block">
                                                <span class="mb-2 d-block">{{ __('Passport Image') }}*</span>
                                                <img src="{{ asset($setting?->kyc_passport_image) }}"
                                                    alt="{{ __('Passport Image') }}">
                                            </label>
                                            <input id="kyc_passport_image" type="file"
                                                accept="image/png, image/jpeg, image/jpg" name="kyc_passport_image">
                                        </div>
                                    </div>
                                </div>
                                @if ($setting?->kyc_selfie_image_required)
                                    <div class="wsus__dashboard_contant_top px-0">
                                        <div class="wsus__dashboard_heading">
                                            <h5>{{ __('Selfie Verification') }}</h5>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-xl-6">
                                            <div class="wsus__dashboard_profile_update_info">
                                                <label for="kyc_selfie_image" class="d-block">
                                                    <span class="mb-2 d-block">{{ __('Selfie Image') }}*</span>
                                                    <img src="{{ asset($setting?->kyc_selfie_image) }}"
                                                        alt="{{ __('Selfie Image') }}">
                                                </label>
                                                <input id="kyc_selfie_image" type="file"
                                                    accept="image/png, image/jpeg, image/jpg" name="kyc_selfie_image">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__dashboard_profile_update_btn">
                                            <button type="submit" class="common_btn">{{ __('Submit') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('frontend_js')
        <script>
            $(document).ready(function() {
                $('input[name="image"]').on("change", function() {
                    var input = this;
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $("#profile_img").attr("src", e.target.result);
                        };
                        reader.readAsDataURL(input.files[0]);
                        $("form#update_profile_image").submit();
                    }
                });

                $("#country_id").on("change", function() {
                    var countryId = $(this).val();
                    updateDropdown("#state_id", countryId ? `${base_url}/state-by-country/${countryId}` : null);
                    updateDropdown("#city_id", null);
                });

                $("#state_id").on("change", function() {
                    var stateId = $(this).val();
                    updateDropdown("#city_id", stateId ? `${base_url}/city-by-state/${stateId}` : null);
                });

                selectExistingLocation();
                @if ($setting?->kyc_status)
                    $("#id_type").on("change", function() {
                        let isPassport = $(this).val() === "passport";
                        $(".passport_box").toggleClass("d-none", !isPassport);
                        $(".national_id_box").toggleClass("d-none", isPassport);
                    });
                @endif
            });

            function updateDropdown(dropdownSelector, url, selected = null) {
                var dropdown = $(dropdownSelector);
                dropdown.html(`<option value=''>${dropdown.data("default")}</option>`).niceSelect("update");
                if (url) {
                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: "json",
                        success: (response) => {
                            dropdown.html(response.html);
                            if (selected && dropdown.find(`option[value="${selected}"]`).length > 0) {
                                dropdown.val(selected);
                            }
                            dropdown.niceSelect("update");
                        },
                        error: handleAjaxError,
                    });
                }
            }

            function handleAjaxError(error) {
                let messages = error.responseJSON?.message;
                if (messages && typeof messages === "object") {
                    $.each(messages, function(key, value) {
                        (Array.isArray(value) ? value : [value]).forEach((msg) => toastr.error(msg));
                    });
                } else {
                    toastr.error(messages || basic_error_message);
                }
            }

            function selectExistingLocation() {
                var country_id = parseInt("{{ old('country_id', $user?->country_id) }}");
                var state_id = parseInt("{{ old('state_id', $user?->state_id) }}");
                var city_id = parseInt("{{ old('city_id', $user?->city_id) }}");
                updateDropdown("#state_id", country_id ? `${base_url}/state-by-country/${country_id}` : null, state_id);
                updateDropdown("#city_id", state_id ? `${base_url}/city-by-state/${state_id}` : null, city_id);
            }
        </script>
    @endpush
</x-frontend.dashboard-master-layout>
