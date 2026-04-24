<div class="animate-in fade-in duration-700">
    <!-- Enhanced Back Navigation -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-6">
        @php
            $backUrl = route('owner.barbers');
            if(request()->query('view') === 'resigned') {
                $backUrl .= '?view=resigned';
            }
        @endphp
        <a href="{{ $backUrl }}" wire:navigate class="group inline-flex items-center gap-6 bg-white border-2 border-black px-8 py-4 hover:bg-black hover:text-white transition-all shadow-[8px_8px_0px_0px_rgba(0,0,0,1)] hover:shadow-none">
            <span class="material-symbols-outlined text-2xl">arrow_back</span>
            <span class="text-xs font-black uppercase tracking-[0.2em]">Back to {{ request()->query('view') === 'resigned' ? 'Resigned Roster' : 'Barber Roster' }}</span>
        </a>

        <div class="flex items-center gap-4">
            <div class="flex bg-white border border-zinc-200 p-1">
                <select wire:model.live="filterMonth" class="border-0 bg-transparent text-[10px] font-black uppercase tracking-widest pl-4 pr-10 py-2 focus:ring-0 cursor-pointer hover:bg-zinc-50">
                    <option value="">All Months</option>
                    @foreach($months as $val => $name)
                        <option value="{{ $val }}">{{ $name }}</option>
                    @endforeach
                </select>
                <div class="w-[1px] bg-zinc-200"></div>
                <select wire:model.live="filterYear" class="border-0 bg-transparent text-[10px] font-black uppercase tracking-widest pl-4 pr-10 py-2 focus:ring-0 cursor-pointer hover:bg-zinc-50">
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
            <button wire:click="exportCsv" class="bg-black text-white px-6 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all flex items-center gap-3">
                <span class="material-symbols-outlined text-sm">download</span>
                <span>Export Dataset</span>
            </button>
        </div>
    </div>

    <!-- Professional Profile Header -->
    <div class="pro-card p-10 mb-12 flex flex-col md:flex-row items-center gap-10">
        <div class="w-32 h-32 border-4 border-zinc-100 p-1 rounded-full overflow-hidden shrink-0">
            @if($barber->photo_path)
                <img src="{{ Storage::url($barber->photo_path) }}" class="w-full h-full object-cover grayscale rounded-full">
            @else
                <div class="w-full h-full bg-zinc-50 flex items-center justify-center rounded-full">
                    <span class="text-4xl font-display font-black text-zinc-200">{{ substr($barber->name, 0, 1) }}</span>
                </div>
            @endif
        </div>
        <div class="text-center md:text-left flex-grow">
            <div class="flex items-center justify-center md:justify-start gap-4 mb-2">
                <span class="px-2 py-0.5 bg-black text-white text-[9px] font-black uppercase tracking-widest">Active Status</span>
                <span class="text-[10px] text-black/60 font-mono">ID: CF-00{{ $barber->id }}</span>
            </div>
            <h2 class="text-4xl md:text-6xl font-display font-black uppercase tracking-tighter text-black leading-none mb-4">{{ $barber->name }}</h2>
            <p class="text-xs text-black/80 uppercase tracking-widest font-bold">{{ $barber->email }}</p>
        </div>
        <div class="w-full md:w-auto">
            <div class="p-8 bg-zinc-50 border border-zinc-100 text-center min-w-[160px]">
                <p class="text-[9px] font-black text-black/60 uppercase tracking-widest mb-2">Barber Rank</p>
                <p class="text-2xl font-display font-black text-black uppercase tracking-tight">Master</p>
            </div>
        </div>
    </div>

    <!-- Analytics Key Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="pro-card p-8">
            <p class="text-[10px] font-black uppercase tracking-widest text-black mb-6">Total Sequences</p>
            <div class="flex items-baseline gap-3">
                <p class="text-5xl font-display font-black text-black">{{ $stats['total_customers'] }}</p>
                <span class="text-[10px] font-bold text-black/60 uppercase tracking-widest">Units</span>
            </div>
        </div>

        <div class="p-8 bg-black text-white shadow-[10px_10px_0px_0px_rgba(0,0,0,0.1)] border border-black">
            <p class="text-[10px] font-black uppercase tracking-widest text-white/60 mb-6">Gross Yield</p>
            <div class="flex items-baseline gap-3">
                <p class="text-5xl font-display font-black text-white">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="pro-card p-8">
            <p class="text-[10px] font-black uppercase tracking-widest text-black mb-6">Average Ticket</p>
            <div class="flex items-baseline gap-3">
                <p class="text-4xl font-display font-black text-black">Rp {{ number_format($stats['average_ticket'], 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Detailed Ledger -->
    <div class="mb-12">
        <div class="flex justify-between items-center mb-6">
            <h4 class="text-xs font-black uppercase tracking-[0.3em] text-black">Transaction Ledger</h4>
            <span class="text-[9px] font-mono text-black/60">Total Entries: {{ $appointments->count() }}</span>
        </div>

        <div class="pro-card overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-zinc-50 border-b border-zinc-200 text-[10px] font-black uppercase tracking-widest text-black/80">
                        <th class="p-5 pl-8">Timeline</th>
                        <th class="p-5">Client Identity</th>
                        <th class="p-5">Service Specification</th>
                        <th class="p-5 text-right pr-8">Yield</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @forelse($appointments as $app)
                        <tr class="border-b border-zinc-100 last:border-0 hover:bg-zinc-50 transition-colors">
                            <td class="p-5 pl-8">
                                <p class="font-bold text-black">{{ $app->start_time->format('d/m/Y') }}</p>
                                <p class="text-[10px] text-black/60 font-mono">{{ $app->start_time->format('H:00') }}</p>
                            </td>
                            <td class="p-5">
                                <p class="font-black text-black uppercase tracking-tight">{{ $app->customer_name }}</p>
                                <p class="text-[10px] text-black/60">{{ $app->customer_email }}</p>
                            </td>
                            <td class="p-5">
                                <span class="px-2 py-1 bg-zinc-100 border border-zinc-200 text-black text-[9px] font-black uppercase tracking-widest">
                                    {{ $app->service->name }}
                                </span>
                            </td>
                            <td class="p-5 text-right pr-8">
                                <div class="flex flex-col items-end gap-2">
                                    <p class="font-mono font-bold text-black text-base">Rp{{ number_format($app->total_price, 0, ',', '.') }}</p>
                                    <div class="flex items-center gap-3">
                                        @if($app->status === 'booked')
                                            <button wire:click="cancelAppointment('{{ $app->group_id }}')" wire:confirm="Are you sure you want to cancel this booking?" class="text-[8px] font-black uppercase tracking-widest text-zinc-300 hover:text-red-600 transition-colors border border-zinc-200 px-2 py-1">
                                                Cancel Book
                                            </button>
                                        @endif
                                        <span class="text-[8px] font-black uppercase tracking-widest {{ $app->status === 'paid' ? 'text-green-600' : ($app->status === 'cancelled' ? 'text-red-600' : 'text-zinc-400') }}">
                                            {{ $app->status }}
                                        </span>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center text-[10px] font-black uppercase tracking-widest text-zinc-400">
                                No transaction coordinates recorded for this timeline
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
