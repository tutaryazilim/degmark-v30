@extends('admin.master_layout')
@section('title')
    <title>{{ __('Subscription History') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Subscription History') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Subscription History') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>{{ __('Serial') }}</th>
                                            <th>{{ __('User') }}</th>
                                            <th>{{ __('Plan') }}</th>
                                            <th>{{ __('Features') }}</th>
                                            <th>{{ __('Price') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Action') }}</th>
                                        </tr>

                                        @forelse ($histories as $index => $history)
                                            <tr>
                                                <td>{{ ++$index }}</td>
                                                <td><a href="{{ route('admin.customer-show', $history?->user_id) }}">{{ $history?->user?->name }}</a></td>
                                                <td>{{ $history->plan_name }}</td>
                                                <td class="d-flex flex-column gap-1 h-auto py-2">
                                                    <span>{{ __('Upload') }} {{ $history?->upload_products }} {{ __('products to your store') }}</span>
                                                    <span>{{ __('Set') }} {{ $history?->featured_product_limit }} {{ __('featured products') }}</span>
                                                    @if($history?->featured_product_limit)
                                                    <span>{{ __('Each product will be featured for') . " {$history?->feature_duration_days} " . __('days') }}</span>
                                                    @endif
                                                </td>
                                                <td>{{ $history?->plan_price > 0 ? specific_currency_with_icon( session('currency_code',$history?->order?->payable_currency), $history?->plan_price) : __('Free') }}
                                                </td>

                                                <td>

                                                    @if ($history->status == 'active')
                                                        <div class="badge bg-success">{{ __('Success') }}</div>
                                                    @else
                                                        <div class="badge bg-danger">{{ __('Pending') }}</div>
                                                    @endif

                                                </td>

                                                <td>
                                                    <a href="{{ route('admin.order', $history->order->order_id) }}"
                                                        class="btn btn-primary btn-sm"><i class="fa fa-eye"></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <x-empty-table :name="__('Subscription')" route=""
                                                create="no" :message="__('No data found!')" colspan="7"></x-empty-table>
                                        @endforelse
                                    </table>
                                </div>
                            </div>

                            @if ($histories->hasPages())
                                <div class="card-footer">
                                    {{ $histories->links('admin.paginate_box') }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>


    <div class="modal fade" tabindex="-1" role="dialog" id="delete">
        <div class="modal-dialog" role="document">
            <form action="" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Delete subscription history') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger">{{ __('Are You Sure to Delete this Plan?') }}</p>
                    </div>
                    <div class="modal-footer">
                        <x-admin.button variant="danger" data-bs-dismiss="modal" text="{{ __('Close') }}" />
                        <x-admin.button type="submit" text="{{ __('Yes, Delete') }}" />
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" role="dialog" id="plan_renew">
        <div class="modal-dialog" role="document">
            <form action="" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Subscription Renew') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger">{{ __('Are you really want to renew this subscription?') }}</p>
                    </div>
                    <div class="modal-footer">
                        <x-admin.button variant="danger" data-bs-dismiss="modal" text="{{ __('Close') }}" />
                        <x-admin.button type="submit" text="{{ __('Yes, Renew') }}" />
                    </div>
                </div>
            </form>
        </div>
    </div>


    @push('js')
        <script>
            $(function() {
                'use strict'

                $('.delete').on('click', function(e) {
                    e.preventDefault();
                    const modal = $('#delete');
                    modal.find('form').attr('action', $(this).data('url'));
                    modal.modal('show');
                })

                $('.plan_renew').on('click', function(e) {
                    e.preventDefault();
                    const modal = $('#plan_renew');
                    modal.find('form').attr('action', $(this).data('url'));
                    modal.modal('show');
                })


            })
        </script>
    @endpush
@endsection
