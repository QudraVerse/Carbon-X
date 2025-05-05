{{-- Style 1 File --}}
<style>
    
.mission_value_vision_style3-content-text-title {
    font-size: 64px;
    margin-bottom: 2.5rem;
    text-transform: capitalize;
    text-align: center;
}

@media (max-width: 1200px) {
    .mission_value_vision_style3-content-text-title {
        font-size: 48px;
    }
}

@media (max-width: 992px) {
    .mission_value_vision_style3-content-text-title {
        font-size: 40px;
    }
}

@media (max-width: 768px) {
    .mission_value_vision_style3-content-text-title {
        font-size: 32px;
    }
}

@media (max-width: 576px) {
    .mission_value_vision_style3-content-text-title {
            font-size: 2rem;
    }
}

</style>
<section id="mission_value_vision_style3" class="mission_value_vision_style3">

    <div class="mission_value_vision_style3-content">


        <div class="mission_value_vision_style3-content-text">
            <div class="mission_value_vision_style3-content-text-tag">
                <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m16.2 19 4.8-7-4.8-7H3l4.8 7L3 19h13.2Z" />
                </svg>
                <p>{{$section_tag}}</p>
            </div>

            <h2 class="mission_value_vision_style3-content-text-title">{{ $title }}</h2>
            <p class="mission_value_vision_style3-content-text-description">{{ $description }}</p>
        </div>


        <div class="mission_value_vision_style3-content-nodes global_container">

            <div class="mission_value_vision_style3-content-nodes-node">
                <img src="./icons/icon-add-user.png" alt="icon">
                <h3>{{ $node_title_1 }}</h3>
                <p>{{ $node_description_1 }}</p>
            </div>
            
            <div class="mission_value_vision_style3-content-nodes-node">
                <img src="./icons/icon-swipe.png" alt="icon">
                <h3>{{ $node_title_2 }}</h3>
                <p>{{ $node_description_2 }}</p>
            </div>
            
            <div class="mission_value_vision_style3-content-nodes-node">
                <img src="./icons/icon-collaboration.png" alt="icon">
                <h3>{{ $node_title_3 }}</h3>
                <p>{{ $node_description_3 }}</p>
            </div>
            
        </div>

        <div class="mission_value_vision_style3-content-actions">
                <x-primary_button path='{{$primary_button_link}}' text="{{$primary_button_label}}"></x-primary_button>
                <x-secondary_button path='{{$secondary_button_link}}' text="{{$secondary_button_label}}">
                </x-secondary_button>
       </div>
    </div>

</section>