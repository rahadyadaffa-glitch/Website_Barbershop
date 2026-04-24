<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Clipflow') }}</title>

    <!-- Unified Design System -->
    <link
        href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;500;600;700;800;900&family=Manrope:wght@400;500;600;700&display=swap"
        rel="stylesheet" data-navigate-track />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" data-navigate-track />

    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries" data-navigate-track></script>
    @include('partials.tailwind-config')
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            background-color: #f9fafb;
            color: #111827;
        }
    </style>
</head>

<body class="font-sans antialiased min-h-screen flex flex-col">
    <header
        class="w-full bg-white border-b border-zinc-200 h-20 px-8 md:px-16 flex items-center justify-start sticky top-0 z-50">
        <a href="/" class="text-2xl font-black tracking-tighter text-black uppercase">Clipflow</a>
    </header>

    <main
        class="min-h-[calc(100vh-80px)] flex items-center justify-center px-6 py-12 relative overflow-hidden bg-white">
        <!-- Technical Blueprint Background -->
        <div class="absolute inset-0 opacity-[0.4] pointer-events-none"
            style="background-image: linear-gradient(#f0f0f0 1px, transparent 1px), linear-gradient(90deg, #f0f0f0 1px, transparent 1px); background-size: 100px 100px;">
        </div>
        <div class="absolute inset-0 opacity-[0.2] pointer-events-none"
            style="background-image: linear-gradient(#f0f0f0 1px, transparent 1px), linear-gradient(90deg, #f0f0f0 1px, transparent 1px); background-size: 20px 20px;">
        </div>

        <!-- Barber Assets (Abstract Dynamic Layout) -->
        <div class="absolute -top-[10%] -left-[10%] w-[55vw] h-[55vw] opacity-[0.08] pointer-events-none hidden lg:block rotate-[-5deg] mix-blend-multiply">
            <img src="{{ asset('images/assets/barber_hand_scissors.png') }}" 
                 class="w-full h-full object-contain grayscale brightness-[1.05] contrast-[1.1]"
                 style="mask-image: radial-gradient(circle, black 40%, transparent 80%); -webkit-mask-image: radial-gradient(circle, black 40%, transparent 80%);">
        </div>
        <div class="absolute top-[25%] -right-[15%] w-[50vw] h-[50vw] opacity-[0.08] pointer-events-none hidden lg:block rotate-[10deg] mix-blend-multiply">
            <img src="{{ asset('images/assets/clipper_hair.png') }}" 
                 class="w-full h-full object-contain grayscale brightness-[1.05] contrast-[1.1]"
                 style="mask-image: radial-gradient(circle, black 40%, transparent 80%); -webkit-mask-image: radial-gradient(circle, black 40%, transparent 80%);">
        </div>

        <!-- Large Background Typography (Watermark) -->
        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none select-none">
            <h2 class="text-[25vw] font-black text-black/[0.012] leading-none uppercase tracking-tighter">CLIP</h2>
            <h2 class="text-[25vw] font-black text-black/[0.012] leading-none uppercase tracking-tighter -mt-[8vw]">FLOW
            </h2>
        </div>

        <!-- Decorative Measurement Lines -->
        <div class="absolute top-20 left-20 w-32 h-px bg-black/10 hidden lg:block"></div>
        <div class="absolute top-20 left-20 w-px h-32 bg-black/10 hidden lg:block"></div>
        <div class="absolute bottom-20 right-20 w-32 h-px bg-black/10 hidden lg:block"></div>
        <div class="absolute bottom-20 right-20 w-px h-32 bg-black/10 hidden lg:block"></div>

        <div class="w-full max-w-md relative z-10">
            {{ $slot }}
        </div>
    </main>

    <footer class="bg-white border-t border-zinc-200 py-16">
        <div class="max-w-7xl mx-auto px-8 md:px-16 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="space-y-2 text-center md:text-left">
                <p class="text-[10px] font-black text-black uppercase tracking-[0.3em]">© 2024 CLIPFLOW. AUTHENTICATION SECURED.</p>
                <p class="text-[8px] font-bold text-black/60 uppercase tracking-widest">ENCRYPTED WORKSPACE // SYSTEM COORDINATES V.2.0</p>
            </div>
            <div class="flex gap-10">
                <a href="#" class="text-[10px] font-black text-zinc-500 hover:text-black uppercase tracking-widest transition-colors">Privacy Policy</a>
                <a href="#" class="text-[10px] font-black text-zinc-500 hover:text-black uppercase tracking-widest transition-colors">Terms of Service</a>
            </div>
        </div>
    </footer>
</body>

</html>