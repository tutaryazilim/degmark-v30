<ul class="right_menu d-flex flex-wrap">
    @auth('web')
        @if (isMultiVendor() && !userAuth()->is_author)
            <li><a class="start_btn" href="{{ route('become.author.page') }}">{{ __('Become an Author') }}</a></li>
        @endif
    @endauth

    <li>
        <a href="javascript:;">
            <img src="{{ asset('frontend/images/menu_user_icon.png') }}" alt="{{ __('User') }}" class="img-fluid w-100">
        </a>
        <ul class="wsus__droap_menu">
            @auth('web')
                @if (userAuth()->is_author && isMultiVendor())
                    <li><a href="{{route('author-profile',userAuth()->username)}}">{{ __('My Profile') }}</a></li>
                    <li><a href="{{ route('select.product.category') }}">{{ __('Upload Product') }}</a></li>
                @endif
                <li><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                <li><a href="{{ route('download') }}">{{ __('Download') }}</a></li>
                <li><a href="{{ route('account.edit', ['tab' => 'password']) }}">{{ __('Change Password') }}</a></li>
                <li>
                    <a href="javascript:;" onclick="event.preventDefault(); $('#logout-form').submit();">
                        {{ __('Log Out') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            @else
                <li><a href="{{ route('login') }}">{{ __('Login') }}</a></li>
            @endauth
        </ul>
    </li>
    <li>
        <a href="{{route('carts')}}">
            <img src="{{ asset('frontend/images/menu_cart_icom.png') }}" alt="{{ __('Cart') }}"
                class="img-fluid w-100">
            <span id="cartQty">{{userAuth()?->cartCount ?? 0}}</span>
        </a>
    </li>
</ul>
