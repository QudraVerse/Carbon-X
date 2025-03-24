<section class="hero-section-style3">
    <!-- Left Side Content -->
    <div class="hero-content">
        <p class="small-title">{{ $subtitle }}</p>
        <h1 class="big-title">{{ $title }}</h1>
        <!-- <p class="short-description">{{ $description }}</p>-->
        <p class="small-description">{{ $description }}</p>
        <div class="hero-section-style3-content-text-actions">
                <x-primary_button path='{{$primary_button_link}}' text="{{$primary_button_label}}"></x-primary_button>
                <x-secondary_button path='{{$secondary_button_link}}' text="{{$secondary_button_label}}">
                </x-secondary_button>
        </div>
    </div>

    <!-- Right Side Image -->
    <div class="hero-image">
        <img src="./bgs/about_overview/bg_img.png" alt="Hero Image">
    </div>
</section>
