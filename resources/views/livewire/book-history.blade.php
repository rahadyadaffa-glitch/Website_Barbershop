<div class="w-full" x-data="{ activeTicket: null }">
    @if (session()->has('message'))
        <div class="p-6 mb-12 text-sm text-green-800 bg-green-50 border border-green-200 uppercase tracking-widest font-bold" role="alert">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="p-6 mb-12 text-sm text-red-800 bg-red-50 border border-red-200 uppercase tracking-widest font-bold" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-stack-xl gap-8">
        <div>
            <h1 class="font-h1 text-4xl md:text-6xl uppercase mb-stack-sm tracking-tighter">Your Legacy</h1>
            <p class="font-label-caps text-label-caps text-black/60">A CHRONICLE OF YOUR PRECISION APPOINTMENTS</p>
        </div>
        
        <div class="flex items-center bg-zinc-50 border border-zinc-200 p-1 shadow-sm">
            <button wire:click="{{ $selectedDate ? 'subDay' : 'subMonth' }}" class="p-4 hover:bg-white transition-all text-black">
                <span class="material-symbols-outlined text-sm font-bold">chevron_left</span>
            </button>
            
            <div class="relative px-8 py-2 cursor-pointer hover:bg-white transition-all group" onclick="document.getElementById('history-date-picker').showPicker()">
                <p class="text-[10px] font-black uppercase tracking-[0.4em] text-black">
                    @if($selectedDate)
                        {{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}
                    @else
                        {{ \Carbon\Carbon::createFromDate($filterYear, $filterMonth, 1)->format('F Y') }}
                    @endif
                </p>
                <input type="date" id="history-date-picker" wire:model.live="selectedDate" class="absolute inset-0 opacity-0 cursor-pointer">
            </div>

            <button wire:click="{{ $selectedDate ? 'addDay' : 'addMonth' }}" class="p-4 hover:bg-white transition-all text-black">
                <span class="material-symbols-outlined text-sm font-bold">chevron_right</span>
            </button>
            
            @if($selectedDate)
                <button wire:click="$set('selectedDate', null)" class="text-[9px] font-black uppercase tracking-widest text-black/60 hover:text-black mr-4 border-l border-zinc-200 pl-4">Month View</button>
            @endif
        </div>
    </div>

    @if($appointmentGroups->isEmpty())
        <div class="pro-card p-24 text-center">
            <p class="text-[10px] font-black text-black/60 uppercase tracking-[0.3em] mb-8">No sequences recorded yet</p>
            <a href="{{ route('book') }}" class="inline-block px-12 py-6 bg-black text-white text-[10px] font-black uppercase tracking-[0.3em] hover:bg-zinc-800 transition-all duration-300">
                Initiate First Booking
            </a>
        </div>
    @else
        <div class="space-y-12">
            @foreach($appointmentGroups as $groupId => $appointments)
                @php 
                    $first = $appointments->first();
                    $totalPrice = $appointments->sum('total_price');
                    $date = $first->start_time->format('D, d M Y');
                    $time = $first->start_time->format('H:00');
                    $status = $first->status;
                @endphp
                <div class="group pro-card p-8 md:p-12 hover:border-black transition-all duration-500 bg-white relative overflow-hidden cursor-pointer"
                     @click="activeTicket = { id: '{{ strtoupper(substr($groupId, 0, 8)) }}-{{ strtoupper(substr($groupId, -4)) }}', date: '{{ $date }}', time: '{{ $time }}', barber: '{{ $first->barber->name ?? 'Former Barber' }}', price: 'Rp {{ number_format($totalPrice, 0, ',', '.') }}', status: '{{ $status }}' }">
                    
                    <!-- Status Indicator -->
                    <div class="absolute top-0 right-0 px-6 py-2 text-[8px] font-black uppercase tracking-widest {{ $status === 'paid' ? 'bg-green-600 text-white' : ($status === 'cancelled' ? 'bg-red-600 text-white' : 'bg-black text-white') }}">
                        {{ $status }}
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-4 gap-12 items-start">
                        <!-- Date & Time -->
                        <div class="space-y-2">
                            <p class="text-[9px] font-black uppercase tracking-widest text-black/60">Timeline Sequence</p>
                            <p class="text-2xl font-display font-black uppercase tracking-tighter text-black leading-none">{{ $date }}</p>
                            <p class="text-lg font-black text-black/60">{{ $time }}</p>
                        </div>

                        <!-- Barber -->
                        <div class="space-y-4">
                            <p class="text-[9px] font-black uppercase tracking-widest text-black/60">Assigned Barber</p>
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-full border border-zinc-200 p-0.5 overflow-hidden">
                                    @if($first->barber && $first->barber->photo_path)
                                        <img src="{{ Storage::url($first->barber->photo_path) }}" class="w-full h-full object-cover grayscale rounded-full">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-zinc-50 rounded-full">
                                            <span class="text-xs font-black text-zinc-300">{{ $first->barber ? substr($first->barber->name, 0, 1) : '?' }}</span>
                                        </div>
                                    @endif
                                </div>
                                <p class="text-lg font-display font-black uppercase tracking-tight text-black">{{ $first->barber->name ?? 'Former Barber' }}</p>
                            </div>
                        </div>

                        <!-- Services -->
                        <div class="space-y-4 md:col-span-1">
                            <p class="text-[9px] font-black uppercase tracking-widest text-black/60">Precision Services</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($appointments as $app)
                                    <span class="text-[9px] font-black bg-zinc-50 border border-zinc-200 px-3 py-1 uppercase text-black">{{ $app->service->name }}</span>
                                @endforeach
                            </div>
                        </div>

                        <!-- Investment & Actions -->
                        <div class="space-y-6 text-right">
                            <div class="space-y-1">
                                <p class="text-[9px] font-black uppercase tracking-widest text-black/60">Total Investment</p>
                                <p class="text-3xl font-display font-black text-black leading-none">Rp {{ number_format($totalPrice, 0, ',', '.') }}</p>
                            </div>
                            
                            @if($status === 'booked')
                                <div class="flex justify-end gap-3 pt-4 border-t border-zinc-100">
                                    <button wire:click.stop="cancelBooking('{{ $groupId }}')" wire:confirm="Purge this booking?" 
                                            class="text-[9px] font-black uppercase tracking-widest text-red-600 hover:bg-red-50 px-4 py-2 border border-red-100 transition-all">
                                        Cancel Sequence
                                    </button>
                                    <button class="text-[9px] font-black uppercase tracking-widest bg-black text-white px-4 py-2 hover:bg-zinc-800 transition-all">
                                        View Ticket
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Ticket Pop-up Modal -->
    <template x-if="activeTicket">
        <div class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[100] flex items-center justify-center p-6" @click="activeTicket = null">
            <div class="bg-white max-w-sm w-full pro-card overflow-hidden shadow-2xl animate-in zoom-in-95 duration-300" @click.stop>
                <div class="p-12 text-center border-b-8 border-black">
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-black/60 mb-8">Clipflow Digital Pass</p>
                    <div class="w-24 h-24 bg-zinc-50 border border-zinc-100 mx-auto flex items-center justify-center mb-8">
                        <span class="material-symbols-outlined text-4xl text-black">qr_code_2</span>
                    </div>
                    <h2 class="text-3xl font-display font-black uppercase tracking-tighter text-black mb-2" x-text="activeTicket.id"></h2>
                    <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400" x-text="activeTicket.status"></p>
                </div>
                
                <div class="p-12 space-y-8 bg-zinc-50">
                    <div class="grid grid-cols-2 gap-8 text-left">
                        <div>
                            <p class="text-[8px] font-black uppercase tracking-widest text-zinc-400 mb-1">Timeline</p>
                            <p class="text-xs font-black text-black uppercase" x-text="activeTicket.date"></p>
                            <p class="text-xs font-black text-zinc-400" x-text="activeTicket.time"></p>
                        </div>
                        <div>
                            <p class="text-[8px] font-black uppercase tracking-widest text-zinc-400 mb-1">Artisan</p>
                            <p class="text-xs font-black text-black uppercase" x-text="activeTicket.barber"></p>
                        </div>
                    </div>
                    
                    <div class="pt-8 border-t border-zinc-200">
                        <p class="text-[8px] font-black uppercase tracking-widest text-zinc-400 mb-1">Settlement</p>
                        <p class="text-2xl font-mono font-black text-black" x-text="activeTicket.price"></p>
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    @if(config('midtrans.dummy_mode') && activeTicket.status !== 'paid')
                        <button @click="@this.call('simulatePaymentSuccess', activeTicket.groupId); activeTicket = null" class="w-full py-6 bg-green-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-green-700 transition-all">
                            Sudah Bayar (Simulate)
                        </button>
                    @endif
                    <button @click="activeTicket = null" class="w-full py-8 bg-black text-white text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all">
                        Dismiss Ticket
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>
