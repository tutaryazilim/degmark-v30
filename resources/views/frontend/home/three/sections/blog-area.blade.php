<section class="wsus__blog pt_95">
    <div class="container">
        <div class="row">
            <div class="col-xl-7 m-auto wow fadeInUp" data-wow-duration="1s">
                <div class="wsus__section_heading mb_25">
                    <h5>{{ __('Read Our Articles and News') }}</h5>
                    <h2>{{ __('Our Latest & Trendy News') }}</h2>
                </div>
            </div>
        </div>
        <div class="row">
            @foreach ($latest_blogs as $blog)
                <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-duration="1s">
                    <div class="wsus__single_blog">
                        <div class="wsus__single_blog_img">
                            <img src="{{ asset($blog?->image) }}" alt="blog" class="img-fluid w-100">
                            <p><span>{{ \Carbon\Carbon::parse($blog->created_at)->format('d') }}</span>
                                {{ \Carbon\Carbon::parse($blog->created_at)->format('F') }}</p>
                        </div>
                        <div class="wsus__single_blog_text">
                            <p> {{ __('By') }} <a href="#">{{ $blog?->admin?->name }}</a></p>
                            <a class="title" href="{{ route('single.blog', $blog?->slug) }}">{{ $blog?->title }}</a>
                            <a class="view_all" href="{{ route('single.blog', $blog?->slug) }}">{{ __('See More') }} <i
                                    class="far fa-long-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
