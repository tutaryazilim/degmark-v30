<div class="alert alert-info mb-0 d-flex flex-column gap-2" role="alert">
    <h6>{{ __('Withdraw Limit') }} : {{ specific_currency_with_icon('USD', $method?->min_amount) }} - {{ specific_currency_with_icon('USD',$method?->max_amount) }}</h6>
    <h6>{{ __('Withdraw Charge') }} : {{ $method?->withdraw_charge }}%</h6>
    <div class=" text-white">
        {!! $method?->description !!}
    </div>
</div>