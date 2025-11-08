@extends('frontend.layouts.master')

@section('meta_title', $blog?->seo_title . ' || ' . $setting->app_name)
@section('meta_description', $blog?->seo_description)

@push('custom_meta')
    <meta property="og:title" content="{{ $blog?->seo_title }}" />
    <meta property="og:description" content="{{ $blog?->seo_description }}" />
    <meta property="og:image" content="{{ asset($blog?->image) }}" />
    <meta property="og:URL" content="{{ url()->current() }}" />
    <meta property="og:type" content="website" />
@endpush

@section('contents')
    <x-frontend.breadcrumb :title="$blog?->title" />

    <section class="wsus__blog_details pt_100">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-8 wow fadeInLeft" data-wow-duration="1s">
                    <div class="wsus__blog_details_img">
                        <img src="{{ asset($blog?->image) }}" alt="{{ $blog?->title }}" class="img-fluid w-100">
                    </div>
                    <ul class="wsus__blog_details_header d-flex flex-wrap">
                        <li><i class="far fa-user"></i> {{ __('By') }} {{ $blog?->admin?->name }}</li>
                        <li><i class="far fa-comment-alt-dots"></i> {{ $blog?->comments_count }} {{ __('Comments') }}</li>
                    </ul>
                    <div class="wsus__blog_details_text">
                        <h3>
                            {{ $blog?->title }}
                        </h3>
                        <p>
                            {!! clean($blog?->description) !!}
                        </p>
                    </div>

                    <div class="wsus__blog_tags_and_share d-flex flex-wrap justify-content-between">
                        <ul class="tag-list d-flex flex-wrap align-items-center">
                            <li><span>{{ __('tags') }}:</span></li>
                            {!! $tagString !!}
                        </ul>
                        <ul class="share d-flex flex-wrap align-items-center">
                            <li><span>{{ __('Share') }}:</span></li>
                            <li><a target="_blank"
                                    href="https://www.facebook.com/sharer/sharer.php?u={{ $blog?->getLink() }}&t={{ $blog?->title }}"><i
                                        class="fab fa-facebook-f"></i></a></li>
                            <li><a target="_blank"
                                    href="https://www.linkedin.com/shareArticle?mini=true&url={{ $blog?->getLink() }}&title={{ $blog?->title }}"><i
                                        class="fab fa-linkedin-in"></i></a></li>
                            <li><a target="_blank" href="https://twitter.com/share?text={{ $blog?->title }}&url={{ $blog?->getLink() }}"><i
                                        class="fab fa-twitter"></i></a></li>
                        </ul>
                    </div>

                    @auth('web')
                        <div class="wsus__comment_input_area mt_50">
                            <h3>{{ __('Leave a Comment') }}</h3>
                            <form action="{{ route('blog.comment.store', $blog->slug) }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__comment_single_input">
                                            <label>{{ __('comment') }}*</label>
                                            <textarea rows="5" name="comment" id="comment" placeholder="{{ __('Type your comment here') }}"></textarea>
                                        </div>
                                    </div>
                                    @if ($setting?->recaptcha_status == 'active')
                                        <div class="col-xl-12">
                                            <div class="wsus__single_com mt_20 blog_comment_recaptcha">
                                                <div class="g-recaptcha" data-sitekey="{{ $setting?->recaptcha_site_key }}">
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="col-xl-12">
                                        <div class="wsus__comment_single_input">
                                            <button class="common_btn2" type="submit">{{ __('Submit Comment') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    @endauth

                    @if ($blog?->comments_count > 0)
                        <div class="wsus__comment_list mt_45">
                            <h3>{{ __('Comments') }} ({{ $blog?->comments_count }})</h3>
                            @foreach ($comments as $comment)
                                <div class="wsus__single_comment">
                                    <p class="comment_date">
                                        {{ formattedDate($comment?->created_at) }}
                                        {{ __('at') }}
                                        {{ formattedTime($comment?->created_at) }} </p>
                                    <p class="comment_des">
                                        {{ html_decode($comment?->comment) }}
                                    </p>
                                    <div class="comment_footer d-flex flex-wrap">
                                        <div class="img">
                                            <img src="{{ asset($setting?->default_avatar) }}"
                                                alt="{{ html_decode($comment?->name) }}" class="img-fluid w-100">
                                        </div>
                                        <div class="text">
                                            <h3>{{ html_decode($comment?->name) }}</h3>
                                            <p>{{ '@' . html_decode(strtolower(str_replace(' ', '_', $comment?->name))) }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            @if ($comments->hasPages())
                                {{ $comments->onEachSide(0)->links('frontend.custom_pagination') }}
                            @endif
                        </div>
                    @endif
                </div>
                <div class="col-xl-4 col-lg-4">
                    <div class="wsus__sidebar" id="sticky_sidebar">
                        <div class="wsus__sidebar_item wsus__sidebar_search mt-0">
                            <h3>{{ __('Search') }}</h3>
                            <form action="{{ route('blogs') }}" method="GET">
                                <input type="text" name="search" placeholder="Search">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </form>
                        </div>
                        <div class="wsus__sidebar_item wsus__sidebar_blog">
                            <h3>{{ __('Popular Post') }}</h3>
                            <ul>
                                @foreach ($popular_blogs as $popular_blog)
                                    <li>
                                        <div class="img">
                                            <img src="{{ asset($popular_blog?->image) }}"
                                                alt="{{ $popular_blog?->title }}" class="img-fluid w-100">
                                        </div>
                                        <div class="text">
                                            <a href="{{ $popular_blog?->getLink() }}">{{ $popular_blog?->title }}</a>
                                            <p><i class="fas fa-calendar-alt"></i>
                                                {{ formattedDate($blog?->created_at) }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="wsus__sidebar_item wsus__sidebar_categories">
                            <h3>{{ __('Categories') }}</h3>
                            <ul>
                                @foreach ($categories as $category)
                                    <li><a href="{{ route('blogs', ['category' => $category?->slug]) }}">{{ $category?->title }}
                                            <span>({{ $category?->posts_count ?? 0 }})</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                        @if ($topTags)
                            <div class="wsus__sidebar_item wsus__sidebar_tags">
                                <h3>{{ __('Popular Tags') }}</h3>
                                <ul class="d-flex flex-wrap">
                                    @foreach ($topTags as $key => $tag)
                                        <li><a class="text-capitalize" href="{{ route('blogs', ['tag' => $key]) }}">{{ $key }}</a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        @php
                            $active_theme = session()->has('demo_theme') ? session()->get('demo_theme')  : DEFAULT_HOMEPAGE;
                            $subscription_section = Modules\Frontend\app\Models\Section::whereHas('home', function ($q) use ($active_theme) {
                                $q->where('slug', $active_theme);
                            })->where('name', 'subscription_box_section')->first();
                        @endphp
                        <div class="wsus__sidebar_item wsus__sidebar_subscribe"
                            style="background: url({{ asset($subscription_section?->global_content?->background_image) }});">
                            <div class="wsus__sidebar_subscribe_overlay">
                                <h3>{{ $subscription_section?->content?->title }}</h3>
                                <p>{{ $subscription_section?->content?->sub_title }}</p>

                                <form id="subscriber-form" action="{{route('newsletter-request')}}">
                                    @csrf
                                    <input type="email" name="email" placeholder="{{ __('Enter Your Email Address') }}">
                                    <button class="common_btn mt-1" type="submit">{{ __('Subscribe') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
