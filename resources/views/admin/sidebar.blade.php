<div class="main-sidebar">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="{{ route('admin.dashboard') }}"><img class="w-75"
                    src="{{ asset($setting?->{'logo_' . DEFAULT_HOMEPAGE}) ?? '' }}"
                    alt="{{ $setting->app_name ?? '' }}"></a>
        </div>

        <div class="sidebar-brand sidebar-brand-sm">
            <a href="{{ route('admin.dashboard') }}"><img src="{{ asset($setting?->favicon) ?? '' }}"
                    alt="{{ $setting->app_name ?? '' }}"></a>
        </div>

        <ul class="sidebar-menu">
            @adminCan('dashboard.view')
                <li class="{{ isRoute('admin.dashboard', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.dashboard') }}"><i class="fas fa-home"></i>
                        <span>{{ __('Dashboard') }}</span>
                    </a>
                </li>
            @endadminCan

            @if (Module::isEnabled('Product'))
                @include('product::sidebar')
            @endif
            @if (Module::isEnabled('Coupon') && checkAdminHasPermission('coupon.management'))
                @include('coupon::sidebar')
            @endif

            @if (Module::isEnabled('Order') && checkAdminHasPermission('order.management'))
                @include('order::sidebar')
            @endif

            @if (Module::isEnabled('Kyc') && checkAdminHasPermission('kyc.management'))
                @include('kyc::sidebar')
            @endif

            @if (Module::isEnabled('Blog'))
                @include('blog::sidebar')
            @endif

            @if (Module::isEnabled('Subscription') &&
                    (checkAdminHasPermission('subscription.management') || checkAdminHasPermission('subscription.assign.plan')))
                @include('subscription::admin.sidebar')
            @endif

            @if (Module::isEnabled('Customer') && checkAdminHasPermission('customer.view'))
                @include('customer::sidebar')
            @endif

            @if (Module::isEnabled('OurTeam') && checkAdminHasPermission('team.management'))
                @include('ourteam::sidebar')
            @endif

            @if (Module::isEnabled('CustomMenu') && checkAdminHasPermission('menu.view'))
                @include('custommenu::sidebar')
            @endif

            @if (Module::isEnabled('PageBuilder') && checkAdminHasPermission('page.view'))
                @include('pagebuilder::sidebar')
            @endif

            @if (Module::isEnabled('Faq') && checkAdminHasPermission('faq.view'))
                @include('faq::sidebar')
            @endif

            @if (Module::isEnabled('SocialLink') && checkAdminHasPermission('social.link.management'))
                @include('sociallink::sidebar')
            @endif

            @if (Module::isEnabled('PaymentWithdraw') && checkAdminHasPermission('payment.withdraw.management'))
                @include('paymentwithdraw::admin.sidebar')
            @endif

            @if (Module::isEnabled('SiteAppearance') && checkAdminHasPermission('appearance.management'))
                @include('siteappearance::sidebar')
            @endif

            @if (Module::isEnabled('Frontend') && checkAdminHasPermission('section.management'))
                @include('frontend::sidebar')
            @endif
            @if (Module::isEnabled('Brand') && checkAdminHasPermission('brand.management'))
                @include('brand::sidebar')
            @endif
            @if (Module::isEnabled('Location') && checkAdminHasPermission('location.view'))
                @include('location::sidebar')
            @endif

            @if (Module::isEnabled('GlobalSetting') &&
                    (checkAdminHasPermission('setting.view') ||
                        checkAdminHasPermission('basic.payment.view') ||
                        checkAdminHasPermission('currency.view') ||
                        checkAdminHasPermission('language.view') ||
                        checkAdminHasPermission('addon.view') ||
                        checkAdminHasPermission('role.view') ||
                        checkAdminHasPermission('admin.view')))
                <li class="{{ isRoute('admin.settings', 'active') }}">
                    <a class="nav-link" href="{{ route('admin.settings') }}"><i class="fas fa-cog"></i>
                        <span>{{ __('Settings') }}</span>
                    </a>
                </li>
            @endif

            @if (Module::isEnabled('NewsLetter') && checkAdminHasPermission('newsletter.view'))
                @include('newsletter::sidebar')
            @endif

            @if (Module::isEnabled('Testimonial') && checkAdminHasPermission('testimonial.view'))
                @include('testimonial::sidebar')
            @endif

            @if (Module::isEnabled('ContactMessage') && checkAdminHasPermission('contact.message.view'))
                @include('contactmessage::sidebar')
            @endif

            <li class="nav-item dropdown {{ isRoute('admin.addon.*') ? 'active' : '' }}" id="addon_sidemenu">
                <a class="nav-link has-dropdown" data-toggle="dropdown" href="#"><i class="fas fa-gem"></i>
                    <span>{{ __('Manage Addon') }} </span>

                </a>
                <ul class="dropdown-menu addon_menu">

                    @includeIf('admin.addons')
                </ul>
            </li>
        </ul>
        <div class="py-3 text-center">
            <div class="btn-sm-group-vertical version_button" role="group" aria-label="Responsive button group">
                <button class="btn btn-primary logout_btn mt-2" disabled>{{ __('Version') }}
                    {{ $setting->version ?? '1.0.0' }}</button>
                <button class="btn btn-danger mt-2"
                    onclick="event.preventDefault(); $('#admin-logout-form').trigger('submit');"><i
                        class="fas fa-sign-out-alt"></i></button>
            </div>
        </div>
    </aside>
</div>
