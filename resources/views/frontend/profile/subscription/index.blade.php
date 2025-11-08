<x-frontend.dashboard-master-layout :title="__('Subscription History')">
    <div class="row mt_30">
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview green d-flex flex-column gap-3">
                <p><i class="fas fa-boxes"></i></p>
                <h4>{{ $total_uploads ?? 0 }}</h4>
                <p class="name">{{ __('Total Upload Limit') }}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview d-flex flex-column gap-3">
                <p><i class="fas fa-upload"></i></p>
                <h4>{{ $already_uploads ?? 0 }}</h4>
                <p class="name">{{ __('Products Uploaded') }}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview orange d-flex flex-column gap-3">
                <p><i class="fas fa-star"></i></p>
                <h4>{{ $already_featured }}/{{ $total_featured ?? 0 }}</h4>
                <p class="name">{{ __('Set Feature Product') }}</p>
            </div>
        </div>
    </div>

    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Subscription History') }}</h5>
                <p>{{ __('Track all your past subscription plans and payments.') }}</p>
            </div>
            @if ($already_featured < $total_featured)
                <div class="wsus__dashboard_contant_btn">
                    <a href="{{ route('set-feature-product') }}" class="common_btn">{{ __('Set Feature Product') }}</a>
                </div>
            @endif
        </div>

        <div class="wsus__dash_course_table">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th class="id">
                                        {{ __('Serial') }}
                                    </th>
                                    <th class="method">
                                        {{ __('Plan') }}
                                    </th>

                                    <th class="amount">
                                        {{ __('Features') }}
                                    </th>
                                    <th class="amount">
                                        {{ __('Price') }}
                                    </th>
                                    <th class="status">
                                        {{ __('Status') }}
                                    </th>
                                    <th class="date">
                                        {{ __('Action') }}
                                    </th>
                                </tr>
                                @forelse ($histories as $index => $history)
                                    <tr>
                                        <td class="id">
                                            <p>{{ ++$index }}</p>
                                        </td>
                                        <td class="method">
                                            <p>{{ $history->plan_name }}</p>
                                        </td>

                                        <td class="amount d-flex flex-column gap-1">
                                            <span>{{ __('Upload') }} {{ $history?->upload_products }} {{ __('products to your store') }}</span>
                                            <span>{{ __('Set') }} {{ $history?->featured_product_limit }}
                                                {{ __('featured products') }}</span>
                                            @if ($history?->featured_product_limit)
                                                <span>{{ __('Each product will be featured for') . " {$history?->feature_duration_days} " . __('days') }}</span>
                                            @endif
                                        </td>
                                        <td class="amount">
                                            <p>{{ $history?->plan_price > 0 ? specific_currency_with_icon(session('currency_code', $history?->order?->payable_currency), $history?->plan_price) : __('Free') }}
                                            </p>
                                        </td>
                                        <td class="status">
                                            @if ($history->status == 'active')
                                                <p class="success">{{ __('Success') }}</p>
                                            @else
                                                <p class="pending">{{ __('Pending') }}</p>
                                            @endif
                                        </td>
                                        <td class="date">
                                            <a href="{{ route('order.show', $history->order->order_id) }}"><i
                                                    class="far fa-eye"></i></a>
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
    @if ($histories->hasPages())
        <div class="row">
            <div class="col-12">
                {{ $histories->links('frontend.custom_pagination') }}
            </div>
        </div>
    @endif

</x-frontend.dashboard-master-layout>
