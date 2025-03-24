{{-- Style 2 File --}}

<section class="hero_section_style2">

<div class="hero_section_style2-left"></div>

<div class="hero_section_style2-middle">
    <h1><span>{{$keyword}}</span> - {{ $title }}</h1>
    <p>{{ $description }}</p>
    {{-- <x-primary_button path={{ $primary_button_link }} text="{{ $primary_button_label }}"></x-primary_button> --}}
    
    <div class="row" style="gap: 2rem">
        <a href="#"><img width="165px" class="maut_button-appstore-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/360px-Google_Play_Store_badge_EN.svg.png" alt="Get it on Google Play"></a>
        <a href="#"> <img width="150px" class="maut_button-appstore-logo" src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Get it on the app store"> </a>
    </div>

</div>

<div class="hero_section_style2-right"></div>

</section>


{{-- 

    <p>{{ $section_tag }}</p>
    
    <p>{{ $title }}</p>
    
    <p>{{ $subtitle }}</p>
    
    <p>{{ $description }}</p>
    
    <p>{{ $primary_button_label }}</p>
    
    <p>{{ $primary_button_link }}</p>
    
    <p>{{ $secondary_button_label }}</p>
    
    <p>{{ $secondary_button_link }}</p>
    
    <p>{{ $keyword }}</p>

--}}