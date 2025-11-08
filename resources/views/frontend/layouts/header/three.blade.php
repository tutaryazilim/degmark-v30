<nav class="navbar navbar-expand-lg main_menu main_menu_3">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            <img src="{{ asset($setting?->logo_three) ?? '' }}" alt="{{ $setting?->app_name }}"
                class="img-fluid w-100">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="far fa-bars menu_icon"></i>
            <i class="far fa-times close_icon"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            @include('frontend.partials.main-menu')
            @include('frontend.partials.right-menu-two')
        </div>
    </div>
</nav>