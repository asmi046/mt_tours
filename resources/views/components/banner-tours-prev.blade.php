<a href="https://www.mirturizma46.ru/tour/sankt-peterburg-zima" class="item buss_item">

    <video autoplay muted loop playsinline poster="{{ asset('video/spb_new_year.webp') }}" class="_video">
        <source src="{{ asset('video/spb_new_year.mp4') }}" type="video/mp4">
    </video>

    <div class="overlay"></div>
    <div class="text">
        Новогодний Санкт-Петербург
    </div>
    <div class="label price_label">
        от 37 000 ₽
    </div>
</a>

{{--

<a href="/black_friday" class="item buss_item">

    <video autoplay muted loop playsinline poster="{{ asset('video/spb_new_year.webp') }}" class="_video">
        <source src="{{ asset('video/black_fr_main.mp4') }}" type="video/mp4">
    </video>

    <div class="overlay"></div>
    <div class="text">
        Черная пятница в МирТуризма46
    </div>
    <div class="label price_label">
        скидки до 20%
    </div>
</a>



<a href="{{ route('school_tours') }}" class="item buss_item">
    <img src="{{ asset('img/school_main_bn.webp') }}" alt="Школьные туры по России">
    <div class="overlay"></div>
    <div class="text">
        Школьные туры по России
    </div>
    <div class="label price_label">
        от 3500 ₽
    </div>
</a>

<a href="https://www.mirturizma46.ru/tour/spiridon" class="item buss_item">
    <img src="{{ asset('img/spiridon_main_bg.webp') }}" alt="Спиридон Тримифунтский">
    <div class="overlay"></div>
    <div class="text">
        Спиридон Тримифунтский
    </div>
    <div class="label price_label">
        6000 ₽
    </div>
</a>

<a href="{{ route('sea_home') }}" class="item buss_item">
    <img src="{{ asset('img/buss.webp') }}" alt="Автобусные туры на море">
    <div class="overlay"></div>
    <div class="text">
        Автобусные туры на море
    </div>
    <div class="label price_label">
        от 15000 ₽
    </div>
</a>



<a href="{{ route("tour_category", 'tury-na-noiabrskie-prazdniki') }}" class="item buss_item">
    <img src="{{ asset('img/flags-russia.webp') }}" alt="Автобусные туры на день Народного Единства">
    <div class="overlay"></div>
    <div class="text">
        Автобусные туры на день Народного Единства
    </div>
    <div class="label price_label">
        от 2500 ₽
    </div>
</a>
--}}


{{-- <a href="{{ route('tour_category', 'new-year') }}" class="item new_year_item">
    <img src="{{ asset('img/new_year/new_head_banner.webp') }}" alt="Новогодние туры от МирТуризма">
    <div class="overlay"></div>
    <div class="text">
        <p>Новый год <br><span class="gold">2026</span><br><span class="smoll">раннее бронирование</span></p>
    </div>
    <div class="label price_label">
        от 2500 ₽
    </div>
</a> --}}

{{-- <div class="dop_param__preview">
    @foreach ($tours as $title => $item)
        @continue(!$item)
        <a href="{{ $item->out_lnk ?? route('tour_page', $item->slug) }}" class="item">
            <img loading="lazy" src="{{ Storage::url($item->img) }}" alt="{{ $item->title }}">
            <div class="overlay"></div>
            <div class="text">
                {!! $title !!}
            </div>
            <div class="label price_label">
                от {{ $item->prices[0]['price'] }} ₽
            </div>
        </a>
    @endforeach

    <a class="button button_icon yakor meny_tours" href="#tours_cat"> <i class="search_icon"></i><span>Больше
            туров</span></a>
</div> --}}

<x-slider-main />
