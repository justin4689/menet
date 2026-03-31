<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <link rel="shortcut icon" href="{{ asset('images/menet-logo.jpeg') }}" type="image/x-icon">

    <title>@yield('title', 'MENET-FP — Gestion des Courriers')</title>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@300;400;500;600&display=swap" rel="stylesheet"/>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --vert:        #1a4a1a;
            --vert-fonce:  #0f2e0f;
            --orange:      #d4640a;
            --creme:       #f5f2ec;
            --creme-card:  #faf9f7;
            --bordure:     #e0ddd5;
            --texte:       #222;
            --texte-muted: #888;
        }

        body {
            font-family: 'Source Sans 3', sans-serif;
            background: var(--creme);
            color: var(--texte);
            min-height: 100vh;
        }
    </style>

    @stack('styles')
</head>
<body>

    @yield('content')

    @stack('scripts')
</body>
</html>
