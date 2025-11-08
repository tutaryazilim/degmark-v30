@props(['title' => cache('setting.app_name') ?? config('app.name')])

<section class="wsus__breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <h1>{{ $title }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">{{__('Home')}}</a></li>
                        <li class="breadcrumb-item">{{ $title }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <div class="breadcrumb_animi_area">
        <ul class="bg_animation breadcrumb_animi">
            <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
        </ul>
        <ul class="bg_animation bg_animation_r breadcrumb_animi breadcrumb_animi_r">
            <li class="wow bounceIn" data-wow-duration=" 1000ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1100ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1200ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1300ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1400ms"></li>
            <li class="wow bounceIn" data-wow-duration=" 1500ms"></li>
        </ul>
    </div>
</section>