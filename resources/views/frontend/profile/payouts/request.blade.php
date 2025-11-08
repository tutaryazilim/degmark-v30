<x-frontend.dashboard-master-layout :title="__('Payout Request')">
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
        <div class="wsus__dashboard_contant_top">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Payout Request') }}</h5>
            </div>
        </div>
        <form action="{{ route('store-payout') }}" class="wsus__dashboard_profile_update" method="POST">
            @csrf
            <div class="row">
                <div class="col-12 d-none" id="method_des_box">
                    <div class="card mb-2">
                        <div class="card-body" id="method_des"></div>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="wsus__dashboard_profile_update_info">
                        <label>{{ __('Method') }}*</label>
                        <select class="select_js" name="withdraw_method_id" id="withdraw_method_id">
                            <option value="">{{ __('Select Method') }}</option>
                            @foreach ($methods as $method)
                                <option @selected($method?->id == old('withdraw_method_id')) value="{{ $method?->id }}">{{ $method?->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-xl-6">
                    <div class="wsus__dashboard_profile_update_info">
                        <label>{{ __('Withdraw Amount') }}*</label>
                        <input type="number" value="{{ old('amount') }}"
                            name="amount">
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="wsus__dashboard_profile_update_info">
                        <label>{{ __('Account Info') }}*</label>
                        <textarea class="summernote" rows="7" name="account_info">{!! clean(old('account_info')) !!}</textarea>
                    </div>
                </div>
                <div class="col-xl-12">
                    <div class="wsus__dashboard_profile_update_btn">
                        <button type="submit" class="common_btn">{{ __('Update') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    @push('frontend_js')
        <script>
            (function($) {
                "use strict";
                $(document).ready(function() {
                    $("#withdraw_method_id").on('change', function() {
                        var methodId = $(this).val();
                        var submitBtn = $('.common_btn');
                        submitBtn.attr('disabled', true);
                        if (!methodId) {
                            $("#method_des_box").addClass('d-none');
                            submitBtn.attr('disabled', false);
                            return;
                        }
                        $.ajax({
                            type: "get",
                            url: `${base_url}/get-withdraw-info/${methodId}`,
                            success: function(response) {
                                $("#method_des").html(response);
                                $("#method_des_box").removeClass('d-none');
                            },
                            error: function() {},
                            complete: function() {
                                submitBtn.attr('disabled', false)
                            }
                        });
                    });
                });
            })(jQuery);
        </script>
    @endpush


</x-frontend.dashboard-master-layout>
