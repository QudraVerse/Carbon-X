{{-- Style 1 File --}}

<section class="double_screen_style1">
    <div style="background-image: url('/bgs/P3.jpg'); background-repeat: no-repeat;background-size: cover;" class="double_screen_style1-card">
        <h2 class="double_screen_style1-card-title">{{$title_1}}</h2>
        <p class="double_screen_style1-card-description">{{$description_1}}</p>
        <x-primary_button path="/services/2" text="{{$button_1}}"></x-primary_button>
    </div>
    <div style="background-image: url('/bgs/P4.jpg'); background-repeat: no-repeat;background-size: cover;" class="double_screen_style1-card">
        <h2 class="double_screen_style1-card-title">{{$title_2}}</h2>
        <p class="double_screen_style1-card-description">{{$description_2}}</p>
        <x-primary_button path="/services/3" text="{{$button_2}}"></x-primary_button>
    </div>
</section>
