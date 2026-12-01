<!DOCTYPE html>
<html lang="pt-AO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'eBoleia — Transportes & Entregas')</title>
    <meta name="description" content="@yield('description', 'eBoleia: levamos mais que encomendas, levamos confiança. Regista-te como motorista e faz parte da nossa equipa em Angola. Brevemente.')">
    <meta name="theme-color" content="#0b2a6f">
    <meta property="og:title" content="eBoleia — Transportes & Entregas">
    <meta property="og:description" content="Levamos mais que encomendas, levamos confiança. Brevemente em Angola.">
    <meta property="og:image" content="{{ asset('images/logo.jpg') }}">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=1">
</head>
<body>
    @yield('content')

    <script src="{{ asset('js/site.js') }}?v=1" defer></script>
</body>
</html>
