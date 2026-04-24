<div class="animate-in fade-in duration-700">
    <!-- Header with Date Filter -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-16 gap-8">
        <div>
            <h1 class="text-4xl md:text-6xl font-display font-black uppercase tracking-tighter text-black leading-none mb-4">Dashboard</h1>
            <p class="text-[10px] font-black uppercase tracking-[0.4em] text-zinc-400">Personal Operational Metrics</p>
        </div>

        <div class="flex items-center bg-zinc-50 border border-zinc-200 p-1">
            <button wire:click="$set('selectedDate', '{{ \Carbon\Carbon::parse($selectedDate)->subDay()->format('Y-m-d') }}')" 
                    class="p-4 hover:bg-white transition-all text-black">
                <span class="material-symbols-outlined text-sm">chevron_left</span>
            </button>
            
            <div class="relative px-8 py-2 cursor-pointer hover:bg-white transition-all group" onclick="document.getElementById('dash-date-picker').showPicker()">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black">
                    {{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}
                </p>
                <input type="date" id="dash-date-picker" wire:model.live="selectedDate" 
                       class="absolute inset-0 opacity-0 cursor-pointer pointer-events-none">
            </div>

            <button wire:click="$set('selectedDate', '{{ \Carbon\Carbon::parse($selectedDate)->addDay()->format('Y-m-d') }}')" 
                    class="p-4 hover:bg-white transition-all text-black">
                <span class="material-symbols-outlined text-sm">chevron_right</span>
            </button>
        </div>
    </div>

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <!-- Total Customers -->
        <div class="pro-card p-12 bg-white border-l-8 border-black">
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-zinc-400 mb-8">Sequence Volume</p>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="text-6xl font-display font-black text-black leading-none mb-2">{{ $stats['total'] }}</h3>
                    <p class="text-[10px] font-black uppercase tracking-widest text-black/60">Scheduled Total</p>
                </div>
                <div class="w-12 h-12 bg-zinc-50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-zinc-300">groups</span>
                </div>
            </div>
        </div>

        <!-- Customers Done -->
        <div class="pro-card p-12 bg-white border-l-8 border-green-600">
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-zinc-400 mb-8">Yield (Paid)</p>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="text-6xl font-display font-black text-green-600 leading-none mb-2">{{ $stats['done'] }}</h3>
                    <p class="text-[10px] font-black uppercase tracking-widest text-black/60">Finalized Cuts</p>
                </div>
                <div class="w-12 h-12 bg-green-50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-green-600">check_circle</span>
                </div>
            </div>
        </div>

        <!-- Customers Not Done -->
        <div class="pro-card p-12 bg-white border-l-8 border-amber-500">
            <p class="text-[10px] font-black uppercase tracking-[0.3em] text-zinc-400 mb-8">Operational Load</p>
            <div class="flex items-end justify-between">
                <div>
                    <h3 class="text-6xl font-display font-black text-amber-500 leading-none mb-2">{{ $stats['pending'] }}</h3>
                    <p class="text-[10px] font-black uppercase tracking-widest text-black/60">Pending Sequences</p>
                </div>
                <div class="w-12 h-12 bg-amber-50 flex items-center justify-center">
                    <span class="material-symbols-outlined text-amber-500">pending_actions</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Access Removed -->
</div>
