<style>
/* Title and Description Styles */
.double_screen_style2-content-text-title {
    font-size: 36px;
    font-weight: bold;
}

.double_screen_style2-content-text-description {
    font-size: 16px;
}

/* Left Side Node Styles */
.double_screen_style2-content-nodes-left {
    background-color: #e9e9e9;
    width: 100%;
    padding: 1rem;
    border-radius: 16px;
}

.double_screen_style2-content-nodes-node h3 {
    font-size: 50px;
}

.double_screen_style2-content-nodes-node img {
    width: 100%;
}

/* Right Side Node Styles */
.double_screen_style2-content-nodes-right {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    width: 100%;
}

.double_screen_style2-content-nodes-node {
    margin: 10px;
    padding: 15px;
    border-radius: 10px;
}

/* Top Section Styling */
.top .double_screen_style2-content-nodes-node {
    background-color: #171926;
    color: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.top .double_screen_style2-content-nodes-node h3 {
    font-size: 50px;
    text-align: left;
}

.top .double_screen_style2-content-nodes-node p {
    font-size: 16px;
    text-align: left;
}

.top .double_screen_style2-content-nodes-node img {
    width: 30%;
}

/* Bottom Section Styling */
.bottom .double_screen_style2-content-nodes-node {
    padding: 20px;
    border-radius: 10px;
}

.bottom .double_screen_style2-content-nodes-node img {
    width: 70%;
}

.bottom .double_screen_style2-content-nodes-node h3 {
    font-size: 30px;
}

.bottom .double_screen_style2-content-nodes-node:nth-child(1) {
    background-color: #fdb543;
}

.bottom .double_screen_style2-content-nodes-node:nth-child(2) {
    background-color: #e9e9e9;
}

/* Action Buttons Styling */
.double_screen_style2-content-actions {
    display: flex;
    gap: 20px;
    justify-content: center;
    margin-top: 2rem;
}

/* Media Queries for Responsiveness */
@media (max-width: 768px) {
    .double_screen_style2-content-text-title {
        font-size: 28px;
    }

    .double_screen_style2-content-nodes-left {
        padding: 10px;
    }

    .top .double_screen_style2-content-nodes-node h3 {
        font-size: 30px;
    }

    .top .double_screen_style2-content-nodes-node p {
        font-size: 14px;
    }

    .top .double_screen_style2-content-nodes-node img {
        width: 50%;
    }

    .bottom .double_screen_style2-content-nodes-node {
        padding: 15px;
    }

    .bottom .double_screen_style2-content-nodes-node img {
        width: 50%;
    }

    .bottom .double_screen_style2-content-nodes-node h3 {
        font-size: 24px;
    }
}

@media (max-width: 480px) {
    .double_screen_style2-content-text-title {
        font-size: 22px;
    }

    .top .double_screen_style2-content-nodes-node h3 {
        font-size: 24px;
    }

    .top .double_screen_style2-content-nodes-node p {
        font-size: 12px;
    }

    .top .double_screen_style2-content-nodes-node img {
        width: 60%;
    }

    .bottom .double_screen_style2-content-nodes-node img {
        width: 60%;
    }
}
</style>
<section id="double_screen4" class="double_screen_style2">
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
                    <img src="./bgs/about_overview/1gmissions.png" alt="icon" style="width: 83%;">
                </div>
            </div>

            <!-- Right Side -->
            <div class="double_screen_style2-content-nodes-right">
                <div class="top">
                    <div class="double_screen_style2-content-nodes-node">
                        <div>
                            <h3>{{ $node_title_2 }}</h3>
                            <p>{{ $node_description_2 }}</p>
                        </div>
                        <img src="./bgs/about_overview/2s_chances.png" alt="icon" style="width: 50%;">
                    </div>
                </div>
                <div class="bottom">
                    <div class="double_screen_style2-content-nodes-node">
                        <h3>{{ $node_title_3 }}</h3>
                        <p>{{ $node_description_3 }}</p>
                        <img src="./bgs/about_overview/4chas.png" alt="icon" style="width: 70%;">
                    </div>
                    <div class="double_screen_style2-content-nodes-node">
                        <img src="./bgs/about_overview/3profile.png" alt="icon" style="width: 70%;">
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
