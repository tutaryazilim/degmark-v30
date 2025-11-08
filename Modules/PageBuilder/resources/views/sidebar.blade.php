<li class="nav-item dropdown {{ isRoute(['admin.custom-pages.*', 'admin.become-author.*', 'admin.about-us.*', 'admin.error-page.*', 'admin.product-type-page.*'], 'active') }}">
    <a href="javascript:void()" class="nav-link has-dropdown"><i
            class="fas fa-pager"></i><span>{{ __('Pages') }}</span></a>

    <ul class="dropdown-menu">
        <li class="{{ isRoute(['admin.about-us.*'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.about-us.index', ['code' => getSessionLanguage()]) }}">
                {{ __('About Us Page') }}
            </a>
        </li>
        <li class="{{ isRoute(['admin.become-author.*'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.become-author.index', ['code' => getSessionLanguage()]) }}">
                {{ __('Become Author Page') }}
            </a>
        </li>
        <li class="{{ isRoute(['admin.product-type.*'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.product-type-page.index', ['code' => getSessionLanguage()]) }}">
                {{ __('Select Category Page') }}
            </a>
        </li>
        <li class="{{ isRoute(['admin.custom-pages.*'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.custom-pages.index') }}">
                {{ __('Custom Pages') }}
            </a>
        </li>
        <li class="{{ isRoute(['admin.error-page.*'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.error-page.index', ['code' => getSessionLanguage()]) }}">
                {{ __('Error Page') }}
            </a>
        </li>
    </ul>
</li>
