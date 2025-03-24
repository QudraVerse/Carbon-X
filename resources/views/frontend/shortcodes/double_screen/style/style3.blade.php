<section class="double_screen_style3">
    <div class="double_screen_style3-content global_container">
        <!-- Top Section -->
        <div class="double_screen_style3-content-top">
            <!-- Left Position -->
            <div class="double_screen_style3-content-top-left">
                <div class="double_screen_style3-content-text-tag" style="padding-bottom: 10px;">
                    <a>{{$tag}} </a>
                </div>
                <x-primary_button path='{{$button_1}}' text="{{$button_1}}"></x-primary_button>
            </div>

            <!-- Center Position -->
            <div class="double_screen_style3-content-center">
                <div class="double_screen_style3-content-text">
                    <h2 class="double_screen_style3-content-top-center-title">{{ $title_1 }}</h2>
                    <p class="double_screen_style3-content-top-center-description">{{ $description_1 }}</p>
                </div>
            </div>

            <!-- Right Position -->
            <div class="double_screen_style3-content-top-right">
                <div class="double_screen_style3-content-top-check">
                    <img src="./icons/icon-add-user.png" alt="check-icon" style="height: 15px;width: 15px;">
                    <a>{{ $check_title_1 }}</a>
                </div>
                <div class="double_screen_style3-content-top-check">
                    <img src="./icons/icon-add-user.png" alt="check-icon" style="height: 15px;width: 15px;">
                    <a>{{ $check_title_2 }}</a>
                </div>
                <div class="double_screen_style3-content-top-check">
                    <img src="./icons/icon-add-user.png" alt="check-icon" style="height: 15px;width: 15px;">
                    <a>{{ $check_title_3 }}</a>
                </div>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="double_screen_style3-content-nodes">
            <div class="double_screen_style3-content-nodes-node">
                <img src="./icons/icon-add-user.png" alt="icon">
                <h3>{{ $node_title_1 }}</h3>
                <p>{{ $node_description_1 }}</p>
            </div>
            <div class="double_screen_style3-content-nodes-node">
                <img src="./icons/icon-swipe.png" alt="icon">
                <h3>{{ $node_title_2 }}</h3>
                <p>{{ $node_description_2 }}</p>
            </div>
            <div class="double_screen_style3-content-nodes-node">
                <img src="./icons/icon-collaboration.png" alt="icon">
                <h3>{{ $node_title_3 }}</h3>
                <p>{{ $node_description_3 }}</p>
            </div>
            <div class="double_screen_style3-content-nodes-node">
                <img src="./icons/icon-collaboration.png" alt="icon">
                <h3>{{ $node_title_4 }}</h3>
                <p>{{ $node_description_4 }}</p>
            </div>
        </div>
    </div>
</section>
