<section id="homepage_cta_style2" class="homepage_cta_style2">
    <div class="homepage_cta_style2-content global_container">
        <h2>{{$title}}</h2>
        <p>{{ $description }}</p>
        <div class="row" style="gap: 2rem">
            <a href="https://play.google.com/store/apps/details?id=com.seniop_alpha"><img width="200px" class="maut_button-appstore-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/7/78/Google_Play_Store_badge_EN.svg/360px-Google_Play_Store_badge_EN.svg.png" alt="Get it on Google Play"></a>
            <a href="https://apps.apple.com/ma/app/seniop/id6744404651"> <img width="180px" class="maut_button-appstore-logo" src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="Get it on the app store"> </a>
        </div>
        <form method="POST" action="{{ route('subscription') }}" class="subscription-form">
            @csrf
            <input type="email" name="email" placeholder="Enter your email" required class="email-input">
            <button type="submit" class="subscribe-button">Subscribe</button>
        </form>
    </div>
</section>