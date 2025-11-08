<x-frontend.dashboard-master-layout :title="__('Reviews')">
    <div class="wsus__dashboard_contant">
        <div class="wsus__dashboard_contant_top">
            <div class="wsus__dashboard_heading">
                <h5>{{ __('Reviews') }}</h5>
                <p>{{ __('Manage and respond to product reviews, monitor customer feedback, and enhance your product experience.') }}</p>
            </div>
        </div>

        <form action="{{ url()->current() }}" method="GET"  class="wsus__dash_course_searchbox wsus__dash_reviews_searchbox">
            <div class="selector_1">
                <select name="rating" class="select_js">
                    <option value="">{{__('All Rating')}}</option>
                    <option value="5" @selected(request('rating') == 5)>5 {{ __('Star') }}</option>
                    <option value="4" @selected(request('rating') == 4)>4 {{ __('Star') }}</option>
                    <option value="3" @selected(request('rating') == 3)>3 {{ __('Star') }}</option>
                    <option value="2" @selected(request('rating') == 2)>2 {{ __('Star') }}</option>
                    <option value="1" @selected(request('rating') == 1)>1 {{ __('Star') }}</option>
                </select>
            </div>
            <div class="selector">
                <select name="orderby" class="select_js">
                    <option value="latest" @selected(request('orderby') == 'latest')>{{ __('Sort by latest') }}</option>
                    <option value="oldest" @selected(request('orderby') == 'oldest')>{{ __('Sort by oldest') }}</option>
                </select>
            </div>
        </form>

        <div class="wsus__dash_reviews">
            <div class="wsus__pro_det_review">
                @forelse ($reviews as $rating)
                    <div class="wsus__single_comment">
                        <p class="comment_date">
                            <span>
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $rating?->rating)
                                        <i class="fas fa-star"></i>
                                    @elseif ($i - 0.5 <= $rating?->rating)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </span>
                            {{ formattedDateTime($rating?->created_at) }}
                        </p>
                        <p class="comment_des">{{ $rating?->review }}</p>
                        <div class="comment_footer d-flex flex-wrap">
                            <div class="img">
                                <img src="{{ asset($rating?->user?->image ?? $setting?->default_avatar) }}"
                                    alt="{{ $rating?->user?->name }}" class="img-fluid w-100">
                            </div>
                            <div class="text">
                                <h3>{{ $rating?->user?->name }}</h3>
                                <p class="d-flex justify-content-between">{{ implode(', ', array_filter([$rating?->user?->country?->name, $rating?->user?->state?->name])) }}</p>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12 pt-4">
                        <h2 class="text-center text-danger">{{ __('Not Found') }}</h2>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @if ($reviews->hasPages())
        <div class="row">
            <div class="col-12">
                {{ $reviews->links('frontend.custom_pagination') }}
            </div>
        </div>
    @endif

    @push('frontend_js')
        <script>
            $(document).ready(function() {
                'use strict';
                $(document).on('change', '.select_js', function() {
                    $(this).closest('form').submit();
                });
            });
        </script>
    @endpush
</x-frontend.dashboard-master-layout>
