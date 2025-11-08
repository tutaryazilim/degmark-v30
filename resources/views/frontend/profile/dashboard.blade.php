<x-frontend.dashboard-master-layout :title="__('Dashboard')">
    <div class="row mt_30">
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview d-flex flex-column gap-3">
                <p><i class="fas fa-file-invoice-dollar"></i></p>
                <h4>{{ $user?->order_items_count ?? 0 }}</h4>
                <p class="name">{{ __('Total Purchase Item') }}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview green d-flex flex-column gap-3">
                <p><i class="fas fa-file-invoice-dollar"></i></p>
                <h4>{{currency($user?->completed_orders_amount_sum)}}</h4>
                <p class="name">{{__('Total Payment')}}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview orange d-flex flex-column gap-3">
                <p><i class="fas fa-bahai"></i></p>
                <h4>{{ $user?->product_reviews_count }}</h4>
                <p class="name">{{ __('Total Review') }}</p>
            </div>
        </div>
    </div>

    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between align-items-center">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Account Details') }}</h5>
            </div>
            <div class="wsus__dashboard_contant_btn">
                <a href="{{ route('account.edit') }}" class="common_btn">{{ __('Edit Account') }}</a>
            </div>
        </div>
        <ul class="wsus__dashboard_profile_info">
            <li><span>{{ __('Name') }} : </span>{{ $user?->name }}</li>
            <li><span>{{ __('Gender') }} : </span>{{ $user?->gender }}</li>
            <li><span>{{ __('Contact') }} : </span>{{ $user?->phone }}</li>
            <li class="text-lowercase"><span>{{ __('Email') }} : </span>{{ $user?->email }}</li>
            <li><span>{{ __('Zip Code') }} : </span>{{ $user?->zip_code }}</li>
            <li><span>{{ __('Country') }} : </span>{{ $user?->country?->name }}</li>
            <li><span>{{ __('State') }} : </span>{{ $user?->state?->name }}</li>
            <li><span>{{ __('City') }} : </span>{{ $user?->city?->name }}</li>
            <li><span>{{ __('Present Address') }} : </span>{{ $user?->address }}</li>
        </ul>
        <div class="wsus__dashboard_profile">
            <div class="text ms-0">
                <h6>{{ __('About Me') }}</h6>
                {!! clean($user?->about_me) !!}
            </div>
        </div>
        <div class="wsus__dashboard_profile">
            <div class="text ms-0">
                <h6>{{ __('My Skills') }}</h6>
                {!! clean($user?->my_skill) !!}
            </div>
        </div>
    </div>
</x-frontend.dashboard-master-layout>
