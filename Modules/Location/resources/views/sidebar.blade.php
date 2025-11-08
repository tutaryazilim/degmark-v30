<li class="nav-item dropdown {{ isRoute(['admin.country.index','admin.state.index','admin.city.index'], 'active') }}">
    <a href="javascript:void()" class="nav-link has-dropdown"><i
            class="fas fa-map-marker-alt"></i><span>{{ __('Locations') }}</span></a>

    <ul class="dropdown-menu">
        <li class="{{ isRoute('admin.country.index', 'active') }}">
            <a class="nav-link" href="{{ route('admin.country.index', ['code' => getSessionLanguage()]) }}">
                {{ __('Country') }}
            </a>
        </li>
        <li class="{{ isRoute('admin.state.index', 'active') }}">
            <a class="nav-link" href="{{ route('admin.state.index', ['code' => getSessionLanguage()]) }}">
                {{ __('State') }}
            </a>
        </li>
        <li class="{{ isRoute('admin.city.index', 'active') }}">
            <a class="nav-link" href="{{ route('admin.city.index', ['code' => getSessionLanguage()]) }}">
                {{ __('City') }}
            </a>
        </li>
    </ul>
</li>
