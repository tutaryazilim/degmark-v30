<div class="wsus__brand">
    <div class="container">
        <div class="row">
            <div class="col-12 mb_30 wow fadeInUp" data-wow-duration="1s">
                <ul class="wsus__brand_item d-flex flex-wrap justify-content-center">
                    @foreach (partners() as $partner)
                        <li>
                            <a href="{{ $partner?->url }}">
                                <img src="{{ asset($partner?->image) }}" alt="{{ $partner?->name }}"
                                    class="img-fluid w-100">
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>