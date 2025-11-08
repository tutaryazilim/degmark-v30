@use(App\Enums\ThemeList)
@if (Module::isEnabled('Frontend'))
    <li
        class="nav-item dropdown {{ isRoute(
            [
                'admin.hero-section.index',
                'admin.why-choose-us-section.index',
                'admin.counter-section.index',
                'admin.special-offer-section.index',
                'admin.mobile-app-section.index',
                'admin.subscription-box-section.index',
                'admin.ads-section.index',
                'admin.contact-section.index',
                'admin.footer-section.index',
            ],
            'active',
        ) }}">
        <a href="javascript:void()" class="nav-link has-dropdown"><i
                class="fas fa-puzzle-piece"></i><span>{{ __('Sections') }}</span></a>

        <ul class="dropdown-menu">
            {{-- Section nav list --}}
            @if (checkAdminHasPermission('section.management'))

                <li class="{{ isRoute('admin.hero-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.hero-section.index', ['code' => 'en']) }}">
                        {{ __('Intro') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.why-choose-us-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.why-choose-us-section.index', ['code' => 'en']) }}">
                        {{ __('Why Choose Us') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.counter-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.counter-section.index', ['code' => 'en']) }}">
                        {{ __('Counter') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.special-offer-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.special-offer-section.index', ['code' => 'en']) }}">
                        {{ __('Special Offer') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.mobile-app-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.mobile-app-section.index', ['code' => 'en']) }}">
                        {{ __('Mobile App') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.subscription-box-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.subscription-box-section.index', ['code' => 'en']) }}">
                        {{ __('Subscription Box') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.contact-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.contact-section.index') }}">
                        {{ __('Contact Page') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.footer-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.footer-section.index') }}">
                        {{ __('Footer') }}
                    </a>
                </li>
                <li class="{{ isRoute('admin.ads-section.index', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.ads-section.index') }}">
                        {{ __('Ads') }}
                    </a>
                </li>
            @endif
        </ul>
    </li>
@endif
