<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal Kemahasiswaan')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'accent-orange': '#F97316',
                            'light-primary': '#001539',
                            'light-on-primary': '#FFFFFF',
                            'light-primary-container': '#102A56',
                            'light-secondary': '#C2410C',
                            'light-on-secondary': '#FFFFFF',
                            'light-secondary-container': '#FFEDD5',
                            'light-on-secondary-container': '#7C2D12',
                            'light-surface': '#F8FAFC',
                            'light-surface-container-lowest': '#FFFFFF',
                            'light-surface-container-low': '#F1F5F9',
                            'light-surface-container': '#E2E8F0',
                            'light-on-surface': '#0F172A',
                            'light-on-surface-variant': '#475569',
                            'light-outline': '#64748B',
                            'light-outline-variant': '#CBD5E1',
                            'light-inverse-primary': '#B0C6FC',
                        },
                        fontFamily: {
                            'headline': ['"Wix Madefor Display"', 'sans-serif'],
                            'body': ['"Instrument Sans"', 'sans-serif'],
                        },
                    },
                },
            };
        </script>
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    <div class="min-h-screen flex flex-col bg-light-surface">
        <x-navbar />

        <main class="flex-1">
            @yield('content')
        </main>

        <x-footer />
    </div>
</body>
</html>
