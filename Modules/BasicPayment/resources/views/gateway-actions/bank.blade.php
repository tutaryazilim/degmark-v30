@php
    $method = $paymentMethod;
    $bank_information = $paymentService->getGatewayDetails($method)->bank_information ?? '';
@endphp
<!DOCTYPE html>
@if (session()->get('text_direction') == 'rtl')
    <html class="no-js" lang="en" dir="rtl">
@else
    <html class="no-js" lang="en">
@endif

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Bank Checkout</title>
    <meta name="robots"
        content="{{ $setting?->search_engine_indexing === 'inactive' ? 'noindex, nofollow' : 'index, follow' }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset($setting?->favicon) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
    <style>
        img {
            max-width: 200px;
        }
    </style>
</head>

<body>
    <section class="d-flex justify-content-center align-items-center min-vh-100">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-md-10 col-lg-7 m-auto wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__login_area">
                        <div class="d-flex justify-content-center my-4">
                            <img class="h-auto" src="{{ asset($setting?->{'logo_' . DEFAULT_HOMEPAGE}) ?? '' }}"
                                alt="{{ $setting?->app_name }}">
                        </div>
                        <form action="{{ route('pay-via-bank') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Bank Name') }} *</label>
                                        <input type="text" placeholder="{{ __('Your bank name') }}"name="bank_name">
                                        @error('bank_name')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Account Number') }} *</label>
                                        <input type="text" name="account_number"
                                            placeholder="{{ __('Your bank account number') }}">
                                        @error('account_number')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Routing Number') }} </label>
                                        <input type="text" name="routing_number"
                                            placeholder="{{ __('Your bank routing number') }}">
                                        @error('routing_number')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Branch') }} *</label>
                                        <input type="text" name="branch"
                                            placeholder="{{ __('Your bank branch name') }}">
                                        @error('branch')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_inpu_area">
                                        <label>{{ __('Transaction') }} *</label>
                                        <input type="text" name="transaction"
                                            placeholder="{{ __('Provide your transaction') }}">
                                        @error('transaction')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-xl-12 mt-2">
                                    <button class="common_btn" type="submit">{{ __('Submit') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</body>

</html>
