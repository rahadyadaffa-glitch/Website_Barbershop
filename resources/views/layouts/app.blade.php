<!DOCTYPE html>
<html class="light" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Clipflow') }}</title>
    
    <!-- Unified Design System -->
    <link href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;500;600;700;800;900&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet" data-navigate-track/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet" data-navigate-track/>
    
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries" data-navigate-track></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js' data-navigate-track></script>
    @include('partials.tailwind-config')
    <style>
        [x-cloak] { display: none !important; }
        body {
            background-color: #f9fafb;
            color: #111827;
        }
        .pro-card {
            background: white;
            border: 1px solid #e5e7eb;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }
    </style>
    @livewireStyles
</head>
<body class="font-sans antialiased min-h-screen flex flex-col">
    <!-- Pro Top Navigation -->
    <nav class="bg-white border-b border-zinc-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center gap-12">
                    <!-- Standardized Clipflow Logo -->
                    <div class="text-2xl font-black tracking-tighter text-black uppercase cursor-default">Clipflow</div>
                    
                    <div class="hidden md:flex items-center gap-1">
                        @if(auth()->user()->role !== 'customer')
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>Dashboard</a>
                        @endif
                        
                        @if(auth()->user()->role === 'owner')
                            <a href="{{ route('owner.barbers') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('owner.barbers*') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>Barbers</a>
                            <a href="{{ route('owner.customers') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('owner.customers*') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>Clients</a>
                            <a href="{{ route('owner.services') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('owner.services*') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>Services</a>
                        @endif

                        @if(auth()->user()->role === 'barber')
                            <a href="{{ route('schedule') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('schedule') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>My Schedule</a>
                        @endif

                        @if(auth()->user()->role === 'customer')
                            <a href="{{ route('book') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('book') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>Book Now</a>
                            <a href="{{ route('history') }}" class="px-4 py-2 text-[10px] font-black uppercase tracking-widest {{ request()->routeIs('history') ? 'bg-zinc-100 text-black' : 'text-zinc-400 hover:text-black' }} transition-colors" wire:navigate>History</a>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-4 pr-6 border-r border-zinc-200">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] font-black text-black uppercase tracking-tight">{{ auth()->user()->name }}</p>
                            <p class="text-[9px] text-zinc-400 font-bold uppercase tracking-widest">{{ auth()->user()->role }}</p>
                        </div>
                        <a href="{{ route('profile') }}" wire:navigate class="w-10 h-10 bg-zinc-50 border border-zinc-200 flex items-center justify-center hover:bg-black hover:text-white transition-all">
                            <span class="material-symbols-outlined text-xl">account_circle</span>
                        </a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-zinc-400 hover:text-black transition-colors">
                            <span class="material-symbols-outlined text-2xl">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="flex-grow py-8 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (isset($header))
                <header class="mb-16">
                    <h1 class="text-5xl md:text-7xl font-display font-black uppercase tracking-tighter text-black leading-none">
                        {{ $header }}
                    </h1>
                </header>
            @endif

            {{ $slot }}
        </div>
    </main>

    <footer class="bg-white border-t border-zinc-200 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-8">
            <div class="space-y-2 text-center md:text-left">
                <p class="text-[10px] font-black text-black uppercase tracking-[0.3em]">© 2024 CLIPFLOW. PRECISION HYGIENE GROUP.</p>
                <p class="text-[8px] font-bold text-black/60 uppercase tracking-widest">AUTHENTIC BARBER SYSTEM // ALL COORDINATES SECURED</p>
            </div>
            <div class="flex gap-10">
                <a href="#" class="text-[10px] font-black text-zinc-500 hover:text-black uppercase tracking-widest transition-colors">Documentation</a>
                <a href="#" class="text-[10px] font-black text-zinc-500 hover:text-black uppercase tracking-widest transition-colors">Support</a>
                <a href="#" class="text-[10px] font-black text-zinc-500 hover:text-black uppercase tracking-widest transition-colors">Legal</a>
            </div>
        </div>
    </footer>

    @stack('scripts')
    @livewireScripts
</body>
</html>
