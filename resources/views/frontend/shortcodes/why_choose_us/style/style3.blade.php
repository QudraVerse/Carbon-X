<section id="why-us-section" class="why_choose_us_style3 global_container">
    <div class="why_choose_us_style3-content">
        <div class="why_choose_us_style3-content-image">
            <img src="./bgs/about_overview/bg_img.png" alt="">
        </div>

        <div class="why_choose_us_style3-content-nodes">
            <h2 class="why_choose_us_style3-content-nodes-title">{{ $title }}</h2>
            <p class="why_choose_us_style3-content-nodes-description">{{ $description }}</p>

            <!-- Accordion Section for Questions -->
            <div class="accordion">
                <div class="accordion-item">
                    <div class="accordion-header" id="question1">
                        <a href="#answer1" class="accordion-toggle">{{ $node_title_1 }} <i class="icon icon-down-arrow1"></i></a>
                    </div>
                    <div id="answer1" class="accordion-body">
                        <p>{{ $node_description_1 }}</p>
                    </div>
                </div>

                <div class="accordion-item">
                    <div class="accordion-header" id="question2">
                        <a href="#answer2" class="accordion-toggle">{{ $node_title_2 }} <i class="icon icon-down-arrow1"></i></a>
                    </div>
                    <div id="answer2" class="accordion-body">
                        <p>{{ $node_description_2 }}</p>
                    </div>
                </div>

                <div class="accordion-item">
                    <div class="accordion-header" id="question3">
                        <a href="#answer3" class="accordion-toggle">{{ $node_title_3 }} <i class="icon icon-down-arrow1"></i></a>
                    </div>
                    <div id="answer3" class="accordion-body">
                        <p>{{ $node_description_3 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
