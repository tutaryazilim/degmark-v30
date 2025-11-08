@extends('admin.master_layout')
@section('title')
    <title>{{ __('Credential Setting') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Credential Setting') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Settings') => route('admin.settings'),
                __('Credential Setting') => '#',
            ]" />
            <div class="section-body">

                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <ul class="nav nav-pills flex-column" id="credentialTab" role="tablist">
                                    @include('globalsetting::credentials.tabs.navbar')
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-body">
                                <div class="tab-content" id="myTabContent2">
                                    @include('globalsetting::credentials.sections.google-recaptcha')
                                    @include('globalsetting::credentials.sections.google-tag')
                                    @include('globalsetting::credentials.sections.google-analytic')
                                    @include('globalsetting::credentials.sections.facebook-pixel')
                                    @include('globalsetting::credentials.sections.social-login')
                                    @include('globalsetting::credentials.sections.tawk-chat')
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
        "use strict";
        $(document).ready(function() {
            $('#copyButton').on('click', function() {
                var copyText = $('#gmail_redirect_url');
                copyText.select();
                document.execCommand('copy');
                toastr.success("{{ __('Copied to clipboard') }}");
            });

            //Tab active setup locally
            activeTabSetupLocally('credentialTab')
        });
    </script>
@endpush