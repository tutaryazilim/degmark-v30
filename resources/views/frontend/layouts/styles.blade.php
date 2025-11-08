<link rel="stylesheet" href="{{ asset('frontend/css/all.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/animate.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/nice-select.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/slick.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/price_range_ui.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/price_range_style.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/percircle.css') }}?v={{ $setting?->version }}">

<link rel="stylesheet" href="{{ asset('frontend/css/spacing.css') }}?v={{ $setting?->version }}">
<link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ $setting?->version }}">
<link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}?v={{ $setting?->version }}">
<link rel="stylesheet" href="{{ asset('global/toastr/toastr.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/css/select2.min.css') }}">
<link rel="stylesheet" href="{{ asset('backend/css/tagify.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/pricing-two.css') }}?v={{ $setting?->version }}">

@if (session()->has('text_direction') && session()->get('text_direction') == 'rtl')
<link rel="stylesheet" href="{{ asset('frontend/css/rtl.css') }}?v={{ $setting?->version }}">
@endif

@stack('css')
