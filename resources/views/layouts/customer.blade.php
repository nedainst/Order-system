<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings['site_name'] ?? 'Warung Order')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    @if(isset($settings['favicon']) && $settings['favicon'])
        <link rel="icon" href="{{ asset('storage/' . $settings['favicon']) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --primary: {{ $settings['primary_color'] ?? '#B91C1C' }};
            --secondary: {{ $settings['secondary_color'] ?? '#FFFFFF' }};
            --accent: {{ $settings['accent_color'] ?? '#FEF2F2' }};
        }
        .bg-primary { background-color: var(--primary) !important; }
        .text-primary { color: var(--primary) !important; }
        .border-primary { border-color: var(--primary) !important; }
        .bg-accent { background-color: var(--accent) !important; }
        .ring-primary { --tw-ring-color: var(--primary) !important; }
        .btn-primary {
            background-color: var(--primary);
            color: #FFFFFF;
            padding: 0.625rem 1.25rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: background-color 0.15s ease, opacity 0.15s ease;
        }
        .btn-primary:hover:not(:disabled) {
            opacity: 0.92;
        }
        .btn-primary:active:not(:disabled) {
            opacity: 0.85;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#FAF7F2] text-[#1F1815] min-h-screen antialiased">
    @yield('content')
    @stack('scripts')
</body>
</html>
