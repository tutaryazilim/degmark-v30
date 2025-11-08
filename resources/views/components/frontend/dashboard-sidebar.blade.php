@php
    $user_auth = userAuth();
@endphp
<div class="wsus__dashboard_sidebar">
    <div class="wsus__dashboard_sidebar_top">
        <div class="dashboard_banner">
            <img src="{{ asset('frontend/images/single_topic_sidebar_banner.webp') }}" alt="{{ $user_auth?->name }}"
                class="img-fluid">
        </div>
        <div class="img">
            <img src="{{ !empty($user_auth?->image) ? asset($user_auth?->image) : asset($setting?->default_avatar) }}"
                alt="{{ $user_auth?->name }}" class="img-fluid w-100">
        </div>
        <h4>{{ $user_auth?->name }}</h4>
        <p>{{ $user_auth?->designation }}</p>
    </div>
    <ul class="wsus__dashboard_sidebar_menu">
        <li>
            <a class="{{ isRoute(['dashboard', 'account.edit']) ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="far fa-user"></i> {{ __('Account') }}
            </a>
        </li>
        @if (userAuth()->is_author && isMultiVendor())
            <li>
                <a class="{{ isRoute(['vendor.products.index']) ? 'active' : '' }}"
                    href="{{ route('vendor.products.index') }}">
                    <i class="fas fa-layer-group"></i> {{ __('Products') }}
                </a>
            </li>
            <li>
                <a class="{{ isRoute(['reviews']) ? 'active' : '' }}" href="{{ route('reviews') }}">
                    <i class="far fa-star"></i> {{ __('Reviews') }}
                </a>
            </li>
        @endif
        <li>
            <a class="{{ isRoute(['orders', 'order.show']) ? 'active' : '' }}" href="{{ route('orders') }}">
                <i class="far fa-shopping-basket"></i> {{ __('Orders') }}
            </a>
        </li>
        <li>
            <a class="{{ isRoute(['wishlist.index']) ? 'active' : '' }}" href="{{ route('wishlist.index') }}">
                <i class="far fa-heart"></i> {{ __('Wishlist') }}
            </a>
        </li>
        <li>
            <a class="{{ isRoute(['download']) ? 'active' : '' }}" href="{{ route('download') }}">
                <i class="far fa-download"></i> {{ __('Download') }}
            </a>
        </li>
        @if (userAuth()->is_author && isMultiVendor())
            @if (is_subscription())
                <li>
                    <a class="{{ isRoute(['subscription','set-feature-product']) ? 'active' : '' }}" href="{{ route('subscription') }}">
                        <i class="far fa-dollar-sign"></i> {{ __('Subscription') }}
                    </a>
                </li>
            @endif
            <li>
                <a class="{{ isRoute(['payouts', 'create-payout']) ? 'active' : '' }}" href="{{ route('payouts') }}">
                    <i class="far fa-usd-circle"></i> {{ __('Payouts') }}
                </a>
            </li>
        @endif
        <li>
            <a href="javascript:;" onclick="event.preventDefault(); $('#user-logout-form').submit();">
                <i class="far fa-sign-out"></i> {{ __('Log Out') }}
            </a>
            <form id="user-logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </li>
    </ul>
</div>
