@php $meta = $this->getBarberMeta($barber->id); @endphp
<div wire:click="selectBarber({{ $barber->id }})"
    class="group cursor-pointer relative w-56 md:w-72 transition-all duration-700 hover:scale-105 z-20 mx-4 md:mx-12">

    <!-- Clothing Peg / Clip -->
    <div
        class="absolute -top-4 left-1/2 -translate-x-1/2 w-4 h-8 bg-zinc-800 rounded-sm z-30 flex flex-col items-center justify-between p-1 shadow-md">
        <div class="w-2 h-2 rounded-full bg-zinc-600"></div>
        <div class="w-full h-0.5 bg-zinc-600"></div>
    </div>

    <!-- The Hanging Card -->
    <div
        class="relative bg-white p-4 border border-zinc-200 shadow-xl group-hover:border-black transition-all duration-500 origin-top animate-sway">
        <div class="aspect-[4/5] bg-zinc-50 overflow-hidden relative mb-4">
            @if($barber->photo_path)
                <img src="{{ Storage::url($barber->photo_path) }}"
                    class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700">
            @else
                <div class="w-full h-full flex items-center justify-center">
                    <span class="text-6xl font-black text-black/5">{{ substr($barber->name, 0, 1) }}</span>
                </div>
            @endif
        </div>

        <div class="text-center relative">
            <h3 class="text-xl font-black uppercase tracking-tighter">{{ $barber->name }}</h3>
            <p class="text-[10px] font-bold text-black/40 uppercase tracking-widest">{{ $meta['title'] }}</p>

            <!-- PERSISTENT CLICK SIGN: Clothing Price Tag (Works on Mobile) -->
            <div class="absolute -right-4 -bottom-6 md:-right-8 md:-bottom-8 z-30">
                <div class="flex flex-col items-center">
                    <div class="w-[1px] h-6 bg-zinc-300"></div> <!-- String -->
                    <div
                        class="bg-black text-white px-4 py-2 text-[9px] font-black uppercase tracking-[0.2em] shadow-xl rotate-12 group-hover:rotate-0 transition-transform duration-500 flex items-center gap-2">
                        Book
                        <span class="material-symbols-outlined text-[10px]">north_east</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes sway {

        0%,
        100% {
            transform: rotate(-1deg);
        }

        50% {
            transform: rotate(1deg);
        }
    }

    .animate-sway {
        animation: sway 3s ease-in-out infinite;
    }

    .group:hover .animate-sway {
        animation-play-state: paused;
    }
</style>