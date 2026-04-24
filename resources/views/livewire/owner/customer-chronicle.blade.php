<div class="animate-in fade-in duration-700">
    <!-- Compact Back Navigation -->
    <div class="mb-8">
        <a href="{{ route('owner.customers') }}" wire:navigate class="group inline-flex items-center gap-3 text-zinc-500 hover:text-black transition-all">
            <span class="material-symbols-outlined text-sm">arrow_back</span>
            <span class="text-[10px] font-black uppercase tracking-widest">Back to Client Roster</span>
        </a>
    </div>

    <!-- Minimalist Client Header -->
    <div class="pro-card p-8 mb-8 flex flex-col md:flex-row justify-between items-center gap-6">
        <div class="flex items-center gap-6">
            <div class="w-16 h-16 bg-zinc-100 border border-zinc-200 flex items-center justify-center rounded-full shrink-0">
                <span class="text-xl font-display font-black text-black">{{ substr($customer->name, 0, 1) }}</span>
            </div>
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h3 class="text-3xl font-display font-black uppercase tracking-tight text-black leading-none">{{ $customer->name }}</h3>
                    <span class="px-2 py-0.5 bg-black text-white text-[8px] font-black uppercase tracking-widest">Client</span>
                </div>
                <p class="text-[10px] font-mono text-zinc-400 uppercase tracking-widest">{{ $customer->email }}</p>
            </div>
        </div>

        <div class="flex items-center gap-3 bg-zinc-50 p-1 border border-zinc-200">
            <div class="flex items-center gap-2 border-r border-zinc-200 pr-4 mr-2">
                <span class="material-symbols-outlined text-zinc-300 text-sm ml-2">calendar_today</span>
                <input type="date" wire:model.live="filterDate" class="border-0 bg-transparent text-[9px] font-black uppercase tracking-widest py-2 focus:ring-0 cursor-pointer">
                @if($filterDate)
                    <button wire:click="$set('filterDate', '')" class="text-[8px] font-black uppercase tracking-widest text-zinc-400 hover:text-black">Clear</button>
                @endif
            </div>

            <div class="flex items-center {{ $filterDate ? 'opacity-20 pointer-events-none' : '' }}">
                <select wire:model.live="filterMonth" class="border-0 bg-transparent text-[9px] font-black uppercase tracking-widest pl-4 pr-10 py-2 focus:ring-0 cursor-pointer">
                    <option value="">All Months</option>
                    @foreach($months as $val => $name)
                        <option value="{{ $val }}">{{ $name }}</option>
                    @endforeach
                </select>
                <div class="w-[1px] h-4 bg-zinc-200"></div>
                <select wire:model.live="filterYear" class="border-0 bg-transparent text-[9px] font-black uppercase tracking-widest pl-4 pr-10 py-2 focus:ring-0 cursor-pointer">
                    @foreach($years as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <!-- High-Density Chronicles Table -->
    <div class="pro-card overflow-hidden mb-8">
        <div class="bg-zinc-50 border-b border-zinc-200 px-8 py-4">
            <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-black">Booking Chronicles</h4>
        </div>
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-white border-b border-zinc-100 text-[9px] font-black uppercase tracking-widest text-zinc-400">
                    <th class="p-4 pl-8">Timeline</th>
                    <th class="p-4">Assigned Barber</th>
                    <th class="p-4">Services Rendered</th>
                    <th class="p-4 text-right pr-8">Yield</th>
                </tr>
            </thead>
            <tbody class="text-xs">
                @forelse($history as $groupId => $apps)
                    @php 
                        $first = $apps->first(); 
                        $total = $apps->sum('total_price');
                    @endphp
                    <tr class="border-b border-zinc-50 last:border-0 hover:bg-zinc-50 transition-colors">
                        <td class="p-4 pl-8">
                            <p class="font-bold text-black uppercase tracking-tight">{{ $first->start_time->format('d M Y') }}</p>
                            <p class="text-[9px] font-mono text-zinc-400">{{ $first->start_time->format('H:00') }}</p>
                        </td>
                        <td class="p-4">
                            <div class="flex items-center gap-3">
                                <div class="w-6 h-6 bg-zinc-100 border border-zinc-200 flex items-center justify-center rounded-full">
                                    <span class="text-[8px] font-black text-black">{{ substr($first->barber->name, 0, 1) }}</span>
                                </div>
                                <span class="font-black text-black uppercase tracking-tighter text-[10px]">{{ $first->barber->name }}</span>
                            </div>
                        </td>
                        <td class="p-4">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($apps as $app)
                                    <span class="text-[8px] font-black bg-zinc-100 border border-zinc-200 px-2 py-0.5 uppercase tracking-tighter text-zinc-600">{{ $app->service->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="p-4 text-right pr-8">
                            <div class="flex flex-col items-end gap-2">
                                <span class="font-mono font-bold text-black text-sm">Rp{{ number_format($total, 0, ',', '.') }}</span>
                                <div class="flex items-center gap-3">
                                    @if($first->status === 'booked')
                                        <button wire:click="cancelAppointment('{{ $first->group_id }}')" wire:confirm="Cancel this booking?" class="text-[8px] font-black uppercase tracking-widest text-zinc-300 hover:text-red-600 transition-colors border border-zinc-200 px-2 py-1">
                                            Cancel
                                        </button>
                                    @endif
                                    <span class="text-[8px] font-black uppercase tracking-widest {{ $first->status === 'paid' ? 'text-green-600' : ($first->status === 'cancelled' ? 'text-red-600' : 'text-zinc-400') }}">
                                        {{ $first->status }}
                                    </span>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-16 text-center text-[10px] font-black uppercase tracking-widest text-zinc-400 italic">
                            No historical coordinates recorded for this identity
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
