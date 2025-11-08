@extends('admin.master_layout') @section('title')
    <title>{{ __('KYC Verification') }}</title>
    @endsection @section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('KYC Verification') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('KYC Verification') => '#',
            ]" />
            <div class="section-body">
                <div class="row">
                    <h2 class="section-title">{{ __('Documents') }}</h2>
                    @if (isset($kycVerification?->documents['kyc_front_image']))
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <x-admin.form-title :text="__('ID Front Image')" />

                                </div>
                                <div class="card-body">
                                    <img height="240px" alt="{{ __('ID Front Image') }}"
                                        src="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_front_image']) }}"
                                        class="w-100 mb-2 object-fit-contain">
                                    <a target="_blank"
                                        href="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_front_image']) }}"
                                        target="_blank" class="btn btn-outline-primary d-block mb-2"><i
                                            class="fas fa-eye"></i>
                                        {{ __('View') }}</a>
                                    <a href="{{ route('admin.storage.image-download', $kycVerification?->documents['kyc_front_image']) }}"
                                        class="btn btn-success d-block"><i class="fas fa-download"></i>
                                        {{ __('Download') }}</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (isset($kycVerification?->documents['kyc_back_image']))
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <x-admin.form-title :text="__('ID Back Image')" />

                                </div>
                                <div class="card-body">
                                    <img height="240px" alt="{{ __('ID Back Image') }}"
                                        src="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_back_image']) }}"
                                        class="w-100 mb-2 object-fit-contain">
                                    <a href="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_back_image']) }}"
                                        target="_blank" class="btn btn-outline-primary d-block mb-2"><i
                                            class="fas fa-eye"></i>
                                        {{ __('View') }}</a>
                                    <a href="{{ route('admin.storage.image-download', $kycVerification?->documents['kyc_back_image']) }}"
                                        class="btn btn-success d-block"><i class="fas fa-download"></i>
                                        {{ __('Download') }}</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (isset($kycVerification?->documents['kyc_passport_image']))
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <x-admin.form-title :text="__('Passport Image')" />

                                </div>
                                <div class="card-body">
                                    <img height="240px" alt="{{ __('Passport Image') }}"
                                        src="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_passport_image']) }}"
                                        class="w-100 mb-2 object-fit-contain">
                                    <a href="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_passport_image']) }}"
                                        target="_blank" class="btn btn-outline-primary d-block mb-2"><i
                                            class="fas fa-eye"></i>
                                        {{ __('View') }}</a>
                                    <a href="{{ route('admin.storage.image-download', $kycVerification?->documents['kyc_passport_image']) }}"
                                        class="btn btn-success d-block"><i class="fas fa-download"></i>
                                        {{ __('Download') }}</a>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if (isset($kycVerification?->documents['kyc_selfie_image']))
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between">
                                    <x-admin.form-title :text="__('Selfie Image')" />

                                </div>
                                <div class="card-body">
                                    <img height="240px" alt="{{ __('Selfie Image') }}"
                                        src="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_selfie_image']) }}"
                                        class="w-100 mb-2 object-fit-contain">
                                    <a href="{{ route('admin.storage.image-view', $kycVerification?->documents['kyc_selfie_image']) }}"
                                        target="_blank" class="btn btn-outline-primary d-block mb-2"><i
                                            class="fas fa-eye"></i>
                                        {{ __('View') }}</a>
                                    <a href="{{ route('admin.storage.image-download', $kycVerification?->documents['kyc_selfie_image']) }}"
                                        class="btn btn-success d-block"><i class="fas fa-download"></i>
                                        {{ __('Download') }}</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
                @use('Modules\Kyc\app\Models\KycVerification')
                @if ($kycVerification?->isPending())
                    <div class="row">
                        <h2 class="section-title">{{ __('Update Status') }}</h2>
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <form action="{{ route('admin.kyc.status-update', $kycVerification?->id) }}"
                                        method="POST">
                                        @csrf
                                        @php
                                            $reason_field_allow_list = [KycVerification::STATUS_APPROVED];
                                        @endphp
                                        <div id="reason_box" @class([
                                            'd-none' => !in_array(old('status'), $reason_field_allow_list)
                                        ])>
                                            <label for="reason">{{ __('Reason') }} <span
                                                    class="text-danger">*</span></label>
                                            <textarea maxlength="255" class="form-control text-area-5" name="reason" id="reason"></textarea>
                                            @error('reason')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <x-admin.form-select name="status" id="status" class="select2"
                                            label="{{ __('Status') }}" required="true">
                                            @foreach (KycVerification::getStatusOptions() as $key => $value)
                                                @if ($key == KycVerification::STATUS_PENDING)
                                                    @continue
                                                @endif
                                                <x-admin.select-option :selected="old('status', $kycVerification?->status) == $key" value="{{ $key }}"
                                                    text="{{ $value }}" />
                                            @endforeach
                                        </x-admin.form-select>
                                        <div class="text-center mt-3">
                                            <x-admin.update-button :text="__('Change')" />
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>
@endsection
@if ($kycVerification?->isPending())
    @push('js')
        <script>
            $(document).ready(function() {
                const reasonFieldAllowList = {!! json_encode($reason_field_allow_list) !!};
                const reasonBox = $('#reason_box');

                $('#status').on('change', function() {
                    reasonBox.toggleClass('d-none', reasonFieldAllowList.includes(parseInt(this.value)));
                });
            })
        </script>
    @endpush
@endif
