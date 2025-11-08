<x-frontend.dashboard-master-layout :title="__('Payouts History')">
    <div class="row mt_30">
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview d-flex flex-column gap-3">
                <p><i class="fas fa-dollar-sign"></i></p>
                <h4>{{ currency($current_balance ?? 0) }}</h4>
                <p class="name">{{ __('Current Balance') }}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview green d-flex flex-column gap-3">
                <p><i class="fas fa-sort-numeric-up"></i></p>
                <h4>{{$total_sale}}</h4>
                <p class="name">{{__('Total Sold')}}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview orange d-flex flex-column gap-3">
                <p><i class="fas fa-dollar-sign"></i></p>
                <h4>{{ currency($total_withdraw ?? 0) }}</h4>
                <p class="name">{{ __('Total Withdraw') }}</p>
            </div>
        </div>
    </div>

    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Payouts History') }}</h5>
                <p>{{ __('Here you can view the complete history of your withdrawal requests.') }}</p>
            </div>
            <div class="wsus__dashboard_contant_btn">
                <a href="{{ route('create-payout') }}" class="common_btn">{{ __('Request Payout') }}</a>
            </div>
        </div>

        <div class="wsus__dash_course_table">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th class="method">
                                        {{ __('Method') }}
                                    </th>
                                    <th class="id">
                                        {{ __('Charge') }}
                                    </th>
                                    <th class="amount">
                                        {{ __('Withdraw Amount') }}
                                    </th>
                                    <th class="amount">
                                        {{ __('Total Amount') }}
                                    </th>
                                    <th class="date">
                                        {{ __('Date') }}
                                    </th>
                                    <th class="status">
                                        {{ __('Status') }}
                                    </th>
                                </tr>
                                @forelse ($withdraws as $withdraw)
                                    <tr>
                                        <td class="method">
                                            <p>{{ $withdraw?->withdraw_method?->name }}</p>
                                        </td>
                                        <td class="id">
                                            <p>{{ currency($withdraw?->total_amount - $withdraw?->withdraw_amount) }}</p>
                                        </td>
                                        <td class="amount"> {{ currency($withdraw?->withdraw_amount) }}</td>
                                        <td class="amount">
                                            <p>{{ currency($withdraw?->total_amount) }}</p>
                                        </td>
                                        <td class="date">
                                            <p>{{formattedDate($withdraw?->created_at)}}</p>
                                        </td>
                                        <td class="status">
                                            @if ($withdraw?->status == 'approved')
                                                <p class="success">{{ __('Paid') }}</p>
                                            @else
                                                <p class="pending">{{ __('Pending') }}</p>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <td colspan="6">
                                        <div class="col-12 my-3">
                                            <h2 class="text-center text-danger">{{ __('Not Found') }}</h2>
                                        </div>
                                    </td>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($withdraws->hasPages())
        <div class="row">
            <div class="col-12">
                {{ $withdraws->links('frontend.custom_pagination') }}
            </div>
        </div>
    @endif

</x-frontend.dashboard-master-layout>
