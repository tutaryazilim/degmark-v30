@use('Modules\Kyc\app\Models\KycVerification')
@php
    $count = Modules\PaymentWithdraw\app\Models\WithdrawRequest::pending()->count();
@endphp
<li
    class="nav-item dropdown {{ isRoute(['admin.withdraw-method.*', 'admin.withdraw-list', 'admin.show-withdraw', 'admin.pending-withdraw-list'], 'active') }}">
    <a href="#" class="nav-link has-dropdown"><i class="far fa-newspaper"></i><span
            class="{{ $count > 0 ? 'beep' : '' }}">{{ __('Withdraw Payment') }}</span></a>

    <ul class="dropdown-menu">
        <li class="{{ isRoute('admin.withdraw-method.*', 'active') }}"><a class="nav-link"
                href="{{ route('admin.withdraw-method.index') }}">{{ __('Withdraw Method') }}</a></li>

        <li class="{{ isRoute('admin.withdraw-list', 'active') }}"><a class="nav-link"
                href="{{ route('admin.withdraw-list') }}">
                <span>{{ __('Withdraw List') }}
                    @if ($count)
                        <small class="me-2 badge bg-danger">{{ $count }}</small>
                    @endif
                </span>
            </a></li>

    </ul>
</li>
