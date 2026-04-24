<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>ClipFlow - Precision Barbering</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries" data-navigate-track></script>
    <link
        href="https://fonts.googleapis.com/css2?family=Epilogue:wght@400;500;600;700;900&family=Manrope:wght@400;500;700&display=swap"
        rel="stylesheet" data-navigate-track />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet" data-navigate-track />
    @include('partials.tailwind-config')
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24;
            font-size: 2.5rem;
        }

        .hero-pattern {
            background-image: radial-gradient(circle at 1px 1px, #000 1px, transparent 0);
            background-size: 40px 40px;
        }

        .global-pattern {
            background-image: radial-gradient(#000000 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            background-attachment: fixed;
        }

        .text-outline-stroke {
            -webkit-text-stroke: 1.5px black;
            color: transparent;
        }

        .float-slow {
            animation: float 10s ease-in-out infinite;
        }

        .float-fast {
            animation: float 5s ease-in-out infinite;
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0) rotate(var(--rot));
            }

            50% {
                transform: translateY(-30px) rotate(calc(var(--rot) + 5deg));
            }
        }
    </style>
</head>

<body
    class="bg-white text-on-background font-body-md antialiased selection:bg-black selection:text-white global-pattern bg-opacity-[0.02]">
    <!-- TopAppBar -->
    <header
        class="fixed top-0 w-full border-b border-black/5 bg-white/80 backdrop-blur-md text-black flex justify-between items-center px-8 md:px-16 h-20 z-50">
        <div class="text-2xl font-black tracking-tighter text-black uppercase">Clipflow</div>
        <div class="flex items-center gap-6">
            <a href="{{ route('book') }}" wire:navigate
                class="font-['Epilogue'] uppercase tracking-widest text-xs font-bold bg-black text-white px-8 py-3 hover:bg-white hover:text-black border border-black transition-all duration-300">
                Book Now
            </a>
        </div>
    </header>

    <main class="pt-20">
        <!-- Minimalist Hero Section -->
        <section
            class="relative min-h-[90vh] flex flex-col items-center justify-center overflow-hidden bg-white px-margin-mobile md:px-margin-desktop">
            <div class="absolute inset-0 z-0">
                <img src="{{ asset('images/floor_top.png') }}"
                    class="w-full h-full object-cover opacity-[0.18] mix-blend-multiply grayscale contrast-125">
            </div>
            <div class="relative z-20 w-full max-w-7xl flex flex-col items-center">
                <div class="relative mb-12 md:mb-16 text-center w-full">
                    <p
                        class="font-label-caps text-[10px] md:text-label-caps tracking-[1em] text-primary/40 uppercase mb-8 block">
                    </p>
                    <h1
                        class="font-display text-[54px] md:text-[140px] leading-[0.85] uppercase tracking-tighter flex flex-col items-center gap-0">
                        <span class="block font-black">Stay sharp</span>
                        <span class="block text-outline-stroke font-light italic md:my-[-15px]">Flow</span>
                        <span class="block font-black tracking-[-0.08em] relative">
                            different
                            <span
                                class="absolute -right-6 md:-right-12 top-2 md:top-6 text-[10px] md:text-lg font-bold tracking-widest uppercase opacity-30">TM</span>
                        </span>
                    </h1>
                </div>
                <a href="{{ route('book') }}"
                    class="group relative bg-black text-white font-label-caps text-xs md:text-sm px-12 md:px-16 py-6 md:py-8 border border-black overflow-hidden transition-all duration-500 tracking-[0.4em] hover:shadow-[0_0_50px_rgba(0,0,0,0.1)] text-center">
                    <span class="relative z-10 group-hover:text-black transition-colors duration-500 uppercase">BOOK
                        APPOINTMENT</span>
                    <div
                        class="absolute inset-0 bg-white translate-y-full group-hover:translate-y-0 transition-transform duration-500">
                    </div>
                </a>
            </div>
            </div>

            <div class="absolute inset-0 w-full h-full pointer-events-none z-10">
                <div class="absolute top-[18%] left-[8%] md:left-[15%] float-slow w-16 md:w-24 text-black opacity-80"
                    </div>

                    <div class="absolute bottom-12 flex flex-col items-center gap-4 opacity-20">
                        <p class="font-label-caps text-[10px] tracking-[0.5em] uppercase">Scroll</p>
                        <div class="w-px h-16 bg-black"></div>
                    </div>
        </section>

        <!-- Information Section -->
        <section class="border-t border-black py-32 px-margin-mobile md:px-margin-desktop bg-white/40">
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-24">
                <div class="p-12 border-2 relative group border-black bg-white">
                    <div class="space-y-12">
                        <div class="inline-block border-b-2 border-black pb-2">
                            <h2 class="font-h2 text-3xl uppercase tracking-tight">Location</h2>
                        </div>
                        <div class="space-y-4">
                            <p class="font-body-lg text-2xl font-light">1204 Razor Row</p>
                            <p class="font-body-lg text-2xl font-light">Precision District</p>
                            <p class="font-body-lg text-2xl font-light">New York, NY 10012</p>
                        </div>
                        <button
                            class="text-xs font-bold uppercase tracking-widest border-b border-black pb-1 hover:opacity-50 transition-opacity">Get
                            Directions</button>
                    </div>
                </div>
                <div class="p-12 border-2 relative group border-black bg-white">
                    <div class="space-y-12">
                        <div class="inline-block border-b-2 border-black pb-2">
                            <h2 class="font-h2 text-3xl uppercase tracking-tight">Hours</h2>
                        </div>
                        <div class="space-y-8">
                            <div class="flex justify-between items-end border-b border-black/20 pb-4">
                                <span class="font-label-caps text-xs tracking-[0.2em] font-black text-black">MONDAY — FRIDAY</span>
                                <span class="font-body-md text-xl tabular-nums">08:00 — 20:00</span>
                            </div>
                            <div class="flex justify-between items-end border-b border-black/20 pb-4">
                                <span class="font-label-caps text-xs tracking-[0.2em] font-black text-black">SATURDAY —
                                    SUNDAY</span>
                                <span class="font-body-md text-xl tabular-nums">09:00 — 18:00</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-white/40 text-black border-t border-black w-full relative z-10">
        <div class="flex flex-col md:flex-row justify-between items-center px-8 md:px-16 py-16 w-full gap-12">
            <div class="text-2xl font-black tracking-tighter text-black uppercase">Clipflow</div>
            <div class="flex gap-12">
                <a class="font-['Manrope'] text-xs uppercase font-bold tracking-widest hover:opacity-50 transition-opacity"
                    href="#">Instagram</a>
                <a class="font-['Manrope'] text-xs uppercase font-bold tracking-widest hover:opacity-50 transition-opacity"
                    href="#">Contact</a>
            </div>
            <p class="font-['Manrope'] text-[10px] uppercase tracking-widest opacity-70">
                © 2026 Clipflow Precision Barbering.
            </p>
        </div>
    </footer>
</body>

</html>