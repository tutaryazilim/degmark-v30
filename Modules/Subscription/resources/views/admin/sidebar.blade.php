<li
    class="nav-item dropdown {{ isRoute(['admin.subscription-plan.*', 'admin.assign-plan', 'admin.subscription-history'], 'active') }}">
    <a href="#" class="nav-link has-dropdown" data-toggle="dropdown"><i class="fas fa-dollar-sign"></i>
        <span>{{ __('Subscription') }}</span>
    </a>
    <ul class="dropdown-menu">
        @adminCan('subscription.management')
            <li class="{{ isRoute('admin.subscription-plan.*', 'active') }}"><a class="nav-link"
                    href="{{ route('admin.subscription-plan.index') }}">{{ __('Subscription Plan') }}</a></li>

            <li class="{{ isRoute(['admin.subscription-history'], 'active') }}">
                <a class="nav-link" href="{{ route('admin.subscription-history') }}">{{ __('Subscription History') }}</a>
            </li>
        @endadminCan
        @adminCan('subscription.assign.plan')
            <li class="{{ isRoute('admin.assign-plan', 'active') }}"><a class="nav-link"
                    href="{{ route('admin.assign-plan') }}">{{ __('Assign Plan') }}</a></li>
        @endadminCan
    </ul>
</li>
