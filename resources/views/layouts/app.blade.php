<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MediGuide Rwanda | Free Healthcare Navigation')</title>
    <meta name="description" content="@yield('description', 'MediGuide Rwanda is a non-profit organisation providing free healthcare navigation to patients across Rwanda. Find the right care, at the right time.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Open Graph --}}
    <meta property="og:title"       content="@yield('title', 'MediGuide Rwanda | Free Healthcare Navigation')">
    <meta property="og:description" content="@yield('description', 'Free healthcare navigation for every Rwandan. No fees, no barriers — just clarity and confidence.')">
    <meta property="og:type"        content="website">
    <meta property="og:locale"      content="en_RW">

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="summary_large_image">
    <meta name="twitter:title"       content="@yield('title', 'MediGuide Rwanda')">
    <meta name="twitter:description" content="@yield('description', 'Free healthcare navigation for every Rwandan.')">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="shell">
        @if (session('status'))
            <div class="flash-shell">
                <div class="container">
                    <div class="flash-message flash-success">{{ session('status') }}</div>
                </div>
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
