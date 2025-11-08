@use('Modules\Order\app\Models\Order')
@use('App\Enums\OrderStatus', 'OrderStatus')
<x-frontend.dashboard-master-layout :title="__('Invoice') . ' || ' . $order?->order_id">
    <div class="wsus__dashboard_contant">
        <div class="wsus__invoice_top">
            <div class="wsus__invoice_logo">
                <img src="{{ asset($setting?->{'logo_' . DEFAULT_HOMEPAGE}) ?? '' }}" alt="{{ $setting->app_name ?? '' }}"
                    class="img-fluid w-100">
            </div>
            <div class="wsus__invoice_heading">
                <h2>{{ __('Invoice') }}</h2>
            </div>
        </div>

        <div class="wsus__invoice_description">
            <h4>{{ __('Invoice to:') }}</h4>
            <div class="row justify-content-between">
                <div class="col-xl-6 col-sm-6">
                    <div class="wsus__invoice_address">
                        <h5>{{ __('Payment Method') }}: <span>{{ $order?->payment_method }}</span></h5>
                        <p><strong>{{ __('Transaction ID') }}: </strong> <span>{{ $order?->transaction_id }}</span></p>
                    </div>
                </div>
                <div class="col-xl-4 col-sm-5">
                    <div class="wsus__invoice_date">
                        <h5>{{ __('Invoice#') }}<span>{{ $order?->order_id }}</span></h5>
                        <h5 class="date">{{ __('Date') }}<span>{{ formattedDate($order?->created_at) }}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="wsus__invoice_table">
            <div class="row">
                <div class="col-12">
                    <div class="table-responsive">
                        <table class="table">
                            <tbody>
                                @if ($order?->order_type == Order::TYPE_PRODUCT)
                                <tr>
                                    <th class="serial">
                                        {{ __('SL') }}
                                    </th>
                                    <th class="description">
                                        {{ __('Product') }}
                                    </th>
                                    <th class="price">
                                        {{ __('Price') }}
                                    </th>
                                    <th class="quantity">
                                        {{ __('Buyer Fee') }}
                                    </th>
                                    <th class="total">
                                        {{ __('Total') }}
                                    </th>
                                </tr>
                                @foreach ($order?->order_items as $key => $order_item)
                                    <tr>
                                        <td class="serial">
                                            <p>{{ $key++ < 10 ? '0' . $key++ : $key++ }}</p>
                                        </td>
                                        <td class="description">
                                            <p>{{ $order_item?->product?->title }}</p>
                                        </td>
                                        <td class="price">
                                            <p>{{ specific_currency_with_icon($order?->payable_currency, $order_item?->price) }}
                                            </p>
                                        </td>
                                        <td class="quantity">
                                            <p>{{ specific_currency_with_icon($order?->payable_currency, $order_item?->buyer_fee) }}
                                            </p>
                                        </td>
                                        <td class="total">
                                            <p>{{ specific_currency_with_icon($order?->payable_currency, $order_item?->total) }}
                                            </p>
                                        </td>
                                    </tr>
                                @endforeach
                                @else
                                <tr>
                                    <th class="serial">
                                        {{ __('SL') }}
                                    </th>
                                    <th width="25%">
                                        {{ __('Plan Name') }}
                                    </th>
                                    <th class="description">
                                        {{ __('Features') }}
                                    </th>
                                    <th class="total">
                                        {{ __('Price') }}
                                    </th>
                                </tr>
                                    <tr>
                                        <td class="serial">
                                            <p>01</p>
                                        </td>
                                        <td width="25%">
                                            <p>{{ $order?->subscription_plan?->plan_name }}
                                            </p>
                                        </td>
                                        <td class="description">
                                            <p>{{ __('Upload') }} {{ $order?->subscription_plan?->upload_products }}
                                                {{ __('products to your store') }}</p>
                                            <p>{{ __('Set') }} {{ $order?->subscription_plan?->featured_product_limit }}
                                                {{ __('featured products') }}</p>
                                            @if ($order?->subscription_plan?->featured_product_limit)
                                                <p>{{ __('Each product will be featured for') . " {$order?->subscription_plan?->feature_duration_days} " . __('days') }}
                                                </p>
                                            @endif
                                        </td>
                                        <td class="total">
                                            <p>{{ $order?->subscription_plan?->plan_price > 0 ? specific_currency_with_icon($order?->payable_currency, $order?->subscription_plan?->plan_price) : __('Free') }}
                                            </p>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="wsus__invoice_final_total">
            <div class="row">
                <div class="col-xl-6 px-0">
                    <div class="wsus__invoice_final_total_left">
                        <p>{{ __('Thank you for your purchase! We value your trust and loyalty.') }}</p>
                    </div>
                </div>
                <div class="col-xl-6 px-0">
                    <div class="wsus__invoice_final_total_right">
                        <h6>{{ __('Sub Total') }}:
                            <span>{{ $order?->subtotal > 0 ?  specific_currency_with_icon($order?->payable_currency, $order?->subtotal)  : __('Free')}}</span>
                        </h6>
                        @if ($order?->discount_usd)
                            <h6>{{ __('Discount') }}:
                                <span>(-) {{ specific_currency_with_icon($order?->payable_currency, $order?->discount) }}</span>
                            </h6>
                        @endif
                        @if ($order?->gateway_charge)
                            <h6>{{ __('Gateway Charge') }}:
                                <span>(+) {{ specific_currency_with_icon($order?->payable_currency, $order?->gateway_charge) }}</span>
                            </h6>
                        @endif
                        <h5 class="mt-0">{{ __('Total') }}:
                            <span>{{ $order?->paid_amount > 0 ?  specific_currency_with_icon($order?->payable_currency, $order?->paid_amount)  : __('Free')}}</span>
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="wsus__invoice_bottom mt-5">
            <p>{{ $order?->user?->address }} <span>{{ $order?->user?->phone }}</span></p>
        </div>
    </div>

    <button class="common_btn mt-3 print-invoice"><i class="fas fa-print"></i> {{ __('Print') }}</button>

    @push('frontend_js')
        <script>
            $(document).ready(function() {
                'use strict';

                $(document).on('click', '.print-invoice', function() {
                    let printContent = document.querySelector('.wsus__dashboard_contant').innerHTML;
                    let originalContent = document.body.innerHTML;

                    document.body.innerHTML = printContent;
                    window.print();
                    document.body.innerHTML = originalContent;
                    location.reload();
                });
            });
        </script>
    @endpush
    @push('css')
        <style>
            @media print {
                body {
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                @page {
                    size: A4 landscape;
                    margin: 1cm;
                }
                .table-responsive {
                    overflow: visible !important;
                }
                table {
                    width: 100% !important;
                    page-break-inside: auto;
                }
                tr {
                    page-break-inside: avoid;
                }
                .print-invoice {
                    display: none !important;
                }
            }
        </style>
    @endpush
</x-frontend.dashboard-master-layout>
