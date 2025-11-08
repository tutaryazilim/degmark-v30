<x-frontend.dashboard-master-layout :title="__('Set Feature Product')">
    <div class="row mt_30">
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview d-flex flex-column gap-3">
                <p><i class="fa fa-calculator"></i></p>
                <h4>{{ $total_featured ?? 0 }}</h4>
                <p class="name">{{ __('Total') }}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview green d-flex flex-column gap-3">
                <p><i class="fa fa-trash"></i></p>
                <h4>{{ $already_featured ?? 0 }}</h4>
                <p class="name">{{ __('Used') }}</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-4">
            <div class="wsus__dashboard_overview orange d-flex flex-column gap-3">
                <p><i class="fas fa-star"></i></p>
                <h4>{{ $total_featured - $already_featured ?? 0 }}</h4>
                <p class="name">{{ __('Available') }}</p>
            </div>
        </div>
    </div>

    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Set Feature Product') }}</h5>
            </div>
        </div>
        @if ($already_featured < $total_featured)
            <form action="{{ route('set-feature-store') }}" class="wsus__dashboard_profile_update" method="POST">
                @csrf
                <div class="row">
                    <div class="col-xl-6">
                        <div class="wsus__dashboard_profile_update_info">
                            <label>{{ __('Products') }}*</label>
                            <select class="select_js" name="product_slug" id="product_slug">
                                <option value="">{{ __('Select Product') }}</option>
                                @foreach ($products as $product)
                                    <option @selected($product?->slug == old('product_slug')) value="{{ $product?->slug }}">
                                        {{ $product?->title }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="wsus__dashboard_profile_update_info">
                            <label>{{ __('Days') }}*</label>
                            <select class="select_js" name="days" id="days">
                                <option value="">{{ __('Select Days') }}</option>
                                @foreach ($available as $key => $value)
                                    @continue($value <= 0)
                                    <option @selected($key == old('days')) value="{{ $key }}">
                                        {{ $key }}
                                        {{ __('Days') }} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="wsus__dashboard_profile_update_btn">
                            <button type="submit" class="common_btn">{{ __('Update') }}</button>
                        </div>
                    </div>
                </div>
            </form>
        @else
            <div class="text-center text-danger wsus__dashboard_profile_update pt_50 pb_50">
                <h4>{{ __('You have already used all your featured product slots.') }}</h4>
            </div>
        @endif
    </div>
</x-frontend.dashboard-master-layout>
