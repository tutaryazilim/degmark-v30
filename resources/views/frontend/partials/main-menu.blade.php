<ul class="navbar-nav m-auto">
    @forelse (mainMenu() as $menu)
        @php
            $has_child = !empty($menu['child']);
            $is_home = $menu['link'] == '/';
        @endphp

        @if ($is_home && $setting?->show_all_homepage == 1)
            <li class="nav-item">
                @php
                    $is_homepage = url()->current() == url('/');
                @endphp
                <a class="nav-link {{ $is_homepage ? 'active' : '' }}" href="{{ route('home') }}">
                    {{ __('Home') }}
                    <i class="fas fa-angle-down"></i>
                </a>
                <ul class="wsus__droap_menu">
                    @foreach (App\Enums\ThemeList::themes() as $theme)
                        <li><a class="{{ session()->get('demo_theme', DEFAULT_HOMEPAGE) == $theme?->name && $is_homepage ? 'active' : '' }}"
                                href="{{ route('change-theme', $theme?->name) }}">{{ $theme?->title }}</a></li>
                    @endforeach
                </ul>
            </li>
        @else
            <li class="nav-item">
                <a class="nav-link {{ url()->current() == url($menu['link']) ? 'active' : '' }}"
                    href="{{ $menu['link'] == '#' || empty($menu['link']) ? 'javascript:;' : url($menu['link']) }}"
                    {{ $menu['open_new_tab'] ? 'target="_blank"' : '' }}>{{ $menu['label'] }}
                    @if ($has_child)
                        <i class="fas fa-angle-down"></i>
                    @endif
                </a>
                @if ($has_child)
                    <ul class="wsus__droap_menu">
                        @foreach ($menu['child'] as $child)
                            <li><a class="{{ url()->current() == url($child['link']) ? 'active' : '' }}"
                                    href="{{ $child['link'] == '#' || empty($child['link']) ? 'javascript:;' : url($child['link']) }}">{{ $child['label'] }}</a>
                            </li>
                        @endforeach

                    </ul>
                @endif

            </li>
        @endif
    @empty
        <li class="nav-item">
            <a class="nav-link active" href="{{ route('home') }}">
                {{ __('Home') }}
            </a>
        </li>
    @endforelse
</ul>