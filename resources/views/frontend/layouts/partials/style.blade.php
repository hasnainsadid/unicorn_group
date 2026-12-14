<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link
    href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700;800&display=swap"
    rel="stylesheet">
<link rel="icon" href="{{ asset('frontend') }}/img/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('frontend') }}/img/favicon-32.png">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('frontend') }}/img/favicon-192.png">
<link rel="apple-touch-icon" href="{{ asset('frontend') }}/img/apple-touch-icon.png">
<meta name="theme-color" content="#05080e">
<link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}?v={{ filemtime(public_path('frontend/css/style.css')) }}">
<link rel="stylesheet" href="{{ asset('frontend') }}/css/extra.css">
<link rel="stylesheet" href="{{ asset('frontend') }}/css/premium.css">
<style>
    img {
        -webkit-user-drag: none;
        user-select: none;
        pointer-events: none;
    }

    .no-copy {
        user-select: none;
    }
</style>
