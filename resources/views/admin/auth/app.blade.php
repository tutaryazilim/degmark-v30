<!DOCTYPE html>
<html lang="en">

    <head>
        <link type="image/x-icon" href="{{ asset($setting?->favicon) }}" rel="shortcut icon">
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">

        @yield('title')

        <link href="{{ asset('backend/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('backend/fontawesome/css/all.min.css') }}" rel="stylesheet">
        <link href="{{ asset('backend/css/style.css') }}?v={{ $setting?->version }}" rel="stylesheet">
        <link href="{{ asset('global/toastr/toastr.min.css') }}" rel="stylesheet">
        <link href="{{ asset('backend/css/dev.css') }}?v={{ $setting?->version }}" rel="stylesheet">
        @if (session()->has('text_direction') && session()->get('text_direction') !== 'ltr')
            <link href="{{ asset('backend/css/rtl.css') }}?v={{ $setting?->version }}" rel="stylesheet">
            <link href="{{ asset('backend/css/dev_rtl.css') }}?v={{ $setting?->version }}" rel="stylesheet">
        @endif

        <script src="{{ asset('global/js/jquery-3.7.1.min.js') }}"></script>

    </head>

    <body>
        <div id="app">
            @yield('content')
        </div>

        <script src="{{ asset('backend/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('global/toastr/toastr.min.js') }}"></script>

        <script>
            @if (Session::has('message'))
                var type = "{{ Session::get('alert-type', 'info') }}"
                switch (type) {
                    case 'info':
                        toastr.info("{{ Session::get('message') }}");
                        break;
                    case 'success':
                        toastr.success("{{ Session::get('message') }}");
                        break;
                    case 'warning':
                        toastr.warning("{{ Session::get('message') }}");
                        break;
                    case 'error':
                        toastr.error("{{ Session::get('message') }}");
                        break;
                }
            @endif
        </script>

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                <script>
                    toastr.error('{{ $error }}');
                </script>
            @endforeach
        @endif

    </body>

</html>
