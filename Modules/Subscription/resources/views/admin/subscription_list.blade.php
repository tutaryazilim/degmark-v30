@extends('admin.master_layout')
@section('title')
    <title>{{ __('Subscription Plan') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <x-admin.breadcrumb title="{{ __('Subscription Plan') }}" :list="[
                __('Dashboard') => route('admin.dashboard'),
                __('Subscription Plan') => '#',
            ]" />

            <div class="section-body">
                <div class="row">
                    <div class="col-12 col-md-12 col-lg-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <x-admin.form-title :text="__('Subscription Plan')" />
                                <div>
                                    <x-admin.add-button :href="route('admin.subscription-plan.create')" />
                                </div>
                            </div>
                            <div class="card-body text-center">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <tr>
                                            <th>{{ __('Serial') }}</th>
                                            <th>{{ __('Name') }}</th>
                                            <th>{{ __('Price') }}</th>
                                            <th>{{ __('Status') }}</th>
                                            <th>{{ __('Action') }}</th>
                                        </tr>

                                        @forelse ($subscription_plans as $index => $subscription_plan)
                                            <tr>
                                                <td>{{ $subscription_plan->serial }}</td>
                                                <td>{{ $subscription_plan->plan_name }}</td>
                                                <td>{{ currency($subscription_plan->plan_price) }}</td>

                                                <td>
                                                    @if ($subscription_plan->status)
                                                        <div class="badge bg-success">{{ __('Active') }}</div>
                                                    @else
                                                        <div class="badge bg-danger">{{ __('Inactive') }}</div>
                                                    @endif
                                                </td>

                                                <td>
                                                    <x-admin.edit-button :href="route('admin.subscription-plan.edit', $subscription_plan->id)" />
                                                    <x-admin.delete-button :id="$subscription_plan->id"  onclick="deleteData" />
                                                </td>
                                            </tr>
                                        @empty
                                            <x-empty-table :name="__('Subscription')" route="admin.subscription-plan.create"
                                                create="yes" :message="__('No data found!')" colspan="6" />
                                        @endforelse
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <x-admin.delete-modal />
@endsection
@push('js')
    <script>
        "use strict"

        function deleteData(id) {
            $("#deleteForm").attr("action", '{{ url('/admin/subscription-plan/') }}' + "/" + id)
        }
    </script>
@endpush