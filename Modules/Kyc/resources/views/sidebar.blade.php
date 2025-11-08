@use('Modules\Kyc\app\Models\KycVerification')
@php
    $count = KycVerification::where('status', KycVerification::STATUS_PENDING)->count();
@endphp
<li class="nav-item dropdown {{ isRoute(['admin.kyc.*'], 'active') }}">
    <a href="javascript:void()" class="nav-link has-dropdown">
        <i class="fas fa-address-card"></i>
        <span class="{{ $count > 0 ? 'beep' : '' }}">{{ __('KYC') }}</span>
    </a>
    <ul class="dropdown-menu">
        <li class="{{ isRoute(['admin.kyc.setting'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.kyc.setting') }}">
                {{ __('Setting') }}
            </a>
        </li>
        <li class="{{ isRoute(['admin.kyc.requests'], 'active') }}">
            <a class="nav-link" href="{{ route('admin.kyc.requests') }}">
                <span>{{ __('Requests') }}
                    @if ($count)
                        <small class="me-2 badge bg-danger">{{$count}}</small>
                    @endif
                </span>
            </a>
        </li>
    </ul>
</li>
