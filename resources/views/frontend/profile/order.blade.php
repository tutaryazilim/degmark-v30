@use('App\Enums\OrderStatus', 'OrderStatus')
<x-frontend.dashboard-master-layout :title="__('Orders')">
    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Orders') }}</h5>
                <p>{{ __('Stay updated on your order details and progress.') }}</p>
            </div>
        </div>
        <div class="wsus__dash_course_table">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                <tr>
                                    <th class="sale text-center">{{ __('Invoice ID') }}</th>
                                    <th class="sale text-center">{{ __('Price') }}</th>
                                    <th class="date text-center">{{ __('Date') }}</th>
                                    <th class="method text-center">{{ __('Method') }}</th>
                                    <th class="status">{{ __('Payment Status') }}</th>
                                    <th class="status">{{ __('Status') }}</th>
                                    <th class="action text-center">{{ __('Action') }}</th>
                                </tr>
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="sale text-center">#{{ $order?->order_id }}</td>
                                        <td class="sale text-center">
                                            <p>{{ $order?->paid_amount > 0 ? specific_currency_with_icon($order?->payable_currency, $order?->paid_amount) : __('Free') }}
                                            </p>
                                        </td>
                                        <td class="date text-center">
                                            <p>{{ formattedDate($order?->created_at) }}</p>
                                        </td>
                                        <td class="method text-center">
                                            <p>{{ $order?->payment_method }}</p>
                                        </td>
                                        <td class="status text-center">
                                            <p class="{{ OrderStatus::getColor($order?->payment_status) }}">
                                                {{ OrderStatus::getLabel($order?->payment_status) }}</p>
                                        </td>
                                        <td class="status text-center">
                                            <p class="{{ OrderStatus::getColor($order?->order_status) }}">
                                                {{ OrderStatus::getLabel($order?->order_status) }}</p>
                                        </td>
                                        <td class="action text-center">
                                            <a href="{{ route('order.show', $order?->order_id) }}"><i class="far fa-eye"></i></a>
                                            @if ($order?->order_status == OrderStatus::DRAFT->value)
                                                <a class="pay-now" href="{{ route('payment', ['order_id' => $order?->order_id]) }}"><i class="fas fa-credit-card"></i></a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <td colspan="7">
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
    @if ($orders->hasPages())
        <div class="row">
            <div class="col-12">
                {{ $orders->links('frontend.custom_pagination') }}
            </div>
        </div>
    @endif
</x-frontend.dashboard-master-layout>
