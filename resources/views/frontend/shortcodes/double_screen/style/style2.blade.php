<section class="double_screen_style2">
    <div class="double_screen_style2-content">
    @if (!empty($title_1) && !empty($title_2))
        <div class="double_screen_style2-content-text">
            <h2 class="double_screen_style2-content-text-title">{{ $title_1 }}</h2>
            <p class="double_screen_style2-content-text-description">{{ $description_1 }}</p>
        </div>
        <div class="double_screen_style2-content-text">
            <h2 class="double_screen_style2-content-text-title">{{ $title_2 }}</h2>
            <p class="double_screen_style2-content-text-description">{{ $description_2 }}</p>
        </div>
    @endif
        <div class="double_screen_style2-content-nodes">
            <!-- Left Side -->
            <div class="double_screen_style2-content-nodes-left">
                <div class="double_screen_style2-content-nodes-node">
                    <h3>{{ $node_title_1 }}</h3>
                    <p>{{ $node_description_1 }}</p>
                    <img src="./icons/icon-add-user.png" alt="icon">
                </div>
            </div>

            <!-- Right Side -->
            <div class="double_screen_style2-content-nodes-right">
                <div class="top">
                    <div class="double_screen_style2-content-nodes-node top">
                        <div>
                            <h3>{{ $node_title_2 }}</h3>
                            <p>{{ $node_description_2 }}</p>
                        </div>
                        <img src="./icons/icon-swipe.png" alt="icon">
                    </div>
                </div>
                <div class="bottom">
                    <div class="double_screen_style2-content-nodes-node">
                        <h3>{{ $node_title_3 }}</h3>
                        <p>{{ $node_description_3 }}</p>
                        <img src="./icons/icon-collaboration.png" alt="icon">
                    </div>
                    <div class="double_screen_style2-content-nodes-node">
                    <img src="./icons/icon-collaboration.png" alt="icon">
                        <h3>{{ $node_title_4 }}</h3>
                        <p>{{ $node_description_4 }}</p>
                        
                    </div>
                </div>
            </div>

        </div>

        @if (!empty($button_1) && !empty($button_2))
        <div class="double_screen_style2-content-actions">
            <x-primary_button path='{{$button_1}}' text="{{$button_1}}"></x-primary_button>
            <x-secondary_button path='{{$button_2}}' text="{{$button_2}}"></x-secondary_button>
        </div>
        @endif
    </div>
</section>
