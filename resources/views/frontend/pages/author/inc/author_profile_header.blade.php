<div class="wsus__profile_header">
    <div class="row">
        <div class="col-xl-12">
            <div class="wsus__profile_header_text">
                <div class="img wow fadeInLeft" data-wow-duration="1s">
                    <img src="{{ !empty($author?->image) ? asset($author?->image) : asset($setting?->default_avatar) }}"
                        alt="{{ $author?->name }}" class="img-fluid w-100">
                    <span></span>
                </div>
                <div class="text wow fadeInRight" data-wow-duration="1s">
                    <h2>{{ html_decode($author?->name) }}</h2>
                    <p class="skills">{{ $author?->designation }}</p>
                    @php
                        $review = Modules\Product\app\Models\ProductReview::whereHas('product', function ($q) use (
                            $author,
                        ) {
                            $q->where('user_id', $author->id);
                        })->active()
                            ->get()
                            ->average('rating');
                        $votes = Modules\Product\app\Models\ProductReview::whereHas('product', function ($q) use (
                            $author,
                        ) {
                            $q->where('user_id', $author->id);
                        })->active()
                            ->get()
                            ->count();
                    @endphp
                    <div class="rating">

                        <div class="user-rating-box2">
                            <span>
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $review)
                                        <i class="fas fa-star"></i>
                                    @elseif ($i - 0.5 <= $review)
                                        <i class="fas fa-star-half-alt"></i>
                                    @else
                                        <i class="far fa-star"></i>
                                    @endif
                                @endfor
                            </span>
                        </div>
                        <p>{{ __('Average rating of') }} {{ $review == 0 ? 0 : $review }} {{ __('based on') }}
                            {{ $votes }} {{ __('votes') }}</p>
                    </div>
                </div>
                <div class="profile_bg_animi">
                    <ul class="bg_animation">
                        <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1800ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1900ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 2000ms"></li>
                    </ul>
                    <ul class="bg_animation bg_animation_r">
                        <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1600ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1700ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1800ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 1900ms"></li>
                        <li class="wow bounceIn" data-wow-duration=" 2000ms"></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <ul class="header_menu d-flex flex-wrap">
        <li><a class="{{ isRoute(['author-profile']) ? 'active' : '' }}"
                href="{{ route('author-profile', $author?->username) }}"><i
                    class="fal fa-layer-group"></i>{{ __('Overview') }}</a>
        </li>
        <li><a class="{{ isRoute(['author-portfolio']) ? 'active' : '' }}"
                href="{{ route('author-portfolio', $author?->username) }}"><i class="far fa-box"></i>
                {{ __('Portfolio') }}</a></li>
    </ul>
</div>
