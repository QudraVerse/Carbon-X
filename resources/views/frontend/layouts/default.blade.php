<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="icon" type="image/svg+xml" href="/favicon/favicon.png">
    <link rel="icon" type="image/png" href="/favicon/favicon.png">
    <title>{{ $page_title }}</title>

    @vite(['resources/css/app.css', 'resources/scss/style.scss', 'resources/js/app.js', 'resources/js/swiper.js', 'resources/js/animations.js'])

    {{-- Swiper JS --}}
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css">
    <script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
</head>

<body class="website antialiased">

    @include('frontend.layouts.header')

    <main>
        {!! processShortcodes($page->content) !!}
    </main>

    @include('frontend.layouts.footer')

    <x-floating-actions /> 
    {{-- <x-floating-sections /> --}}
    <x-floating-whatsapp />
</body>

</html>