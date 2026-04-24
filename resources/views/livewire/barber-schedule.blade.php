<div class="relative flex flex-col h-[calc(100vh-80px)] bg-white overflow-hidden" 
     x-data="{ 
        activeTicket: null,
        selectedDate: @entangle('selectedDate'),
        hours: ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'],
        appointments: @entangle('appointments'),
        
        getEventStyle(app) {
            // Parse 'YYYY-MM-DD HH:mm:ss' manually
            const parts = app.start.split(' ');
            const timeParts = parts[1].split(':');
            const startHour = parseInt(timeParts[0]) + (parseInt(timeParts[1]) / 60);
            
            const endParts = app.end.split(' ');
            const endTimeParts = endParts[1].split(':');
            const endHour = parseInt(endTimeParts[0]) + (parseInt(endTimeParts[1]) / 60);
            
            const duration = endHour - startHour;
            
            // Calculate top position (each hour is 120px height)
            const top = (startHour - 8) * 120;
            const height = duration * 120;
            
            return `top: ${top}px; height: ${height}px; background-color: ${app.backgroundColor};`;
        },

        openDetail(app) {
            const startTime = app.start.split(' ')[1].substring(0, 5);
            const endTime = app.end.split(' ')[1].substring(0, 5);
            
            this.activeTicket = {
                groupId: app.extendedProps.groupId,
                customer: app.extendedProps.customer,
                service: app.extendedProps.service,
                time: startTime + ' - ' + endTime,
                phone: app.extendedProps.phone,
                price: app.extendedProps.price,
                status: app.extendedProps.status
            };
            document.getElementById('event-detail').classList.remove('translate-x-full');
        },

        closeDetail() {
            document.getElementById('event-detail').classList.add('translate-x-full');
            this.activeTicket = null;
        }
     }"
>
    <!-- Header with Tools (Search Removed) -->
    <div class="flex items-center justify-between px-8 py-4 border-b border-zinc-100 bg-white z-20">
        <div class="flex items-center gap-8">
            <h1 class="text-xl font-display font-black uppercase tracking-tighter text-black">Precision Timeline</h1>
            <div class="flex items-center bg-zinc-50 border border-zinc-200 p-1 shadow-sm">
                <button wire:click="$set('selectedDate', '{{ \Carbon\Carbon::parse($selectedDate)->subDay()->format('Y-m-d') }}')" class="p-4 hover:bg-white transition-all text-black">
                    <span class="material-symbols-outlined text-sm font-bold">chevron_left</span>
                </button>
                
                <div class="px-8 py-2 cursor-pointer hover:bg-white transition-all group" wire:click="$set('selectedDate', '{{ now()->format('Y-m-d') }}')">
                    <p class="text-[10px] font-black uppercase tracking-[0.4em] text-black">
                        {{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}
                    </p>
                </div>

                <button wire:click="$set('selectedDate', '{{ \Carbon\Carbon::parse($selectedDate)->addDay()->format('Y-m-d') }}')" class="p-4 hover:bg-white transition-all text-black">
                    <span class="material-symbols-outlined text-sm font-bold">chevron_right</span>
                </button>
            </div>
        </div>
        
        <div></div>
    </div>

    <!-- Vertical Timeline Scroll Area -->
    <div class="flex-1 overflow-y-auto bg-white relative custom-scrollbar">
        <div class="flex min-h-max relative">
            <!-- Hours Column (Left) -->
            <div class="w-32 bg-zinc-50 border-r border-zinc-200 sticky left-0 z-10">
                <template x-for="hour in hours">
                    <div class="h-[120px] flex items-start justify-center pt-4 border-b border-zinc-100">
                        <p class="text-[13px] font-black uppercase tracking-tighter text-black" x-text="hour"></p>
                    </div>
                </template>
            </div>

            <!-- Grid Content Area -->
            <div class="flex-1 relative bg-white">
                <!-- Horizontal Grid Lines -->
                <div class="absolute inset-0 pointer-events-none">
                    <template x-for="hour in hours">
                        <div class="h-[120px] border-b border-zinc-300 w-full"></div>
                    </template>
                </div>

                <!-- Events Layer -->
                <div class="relative w-full px-8">
                    <template x-for="app in appointments">
                        <div @click="openDetail(app)"
                             class="absolute left-8 right-8 flex flex-col justify-center px-8 cursor-pointer hover:brightness-110 transition-all border-l-8 shadow-sm group overflow-hidden"
                             :style="getEventStyle(app) + ' border-color: rgba(255,255,255,0.2);'">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="text-xs font-black uppercase tracking-tight text-white mb-1" x-text="app.extendedProps.customer"></p>
                                    <p class="text-[9px] font-black uppercase tracking-[0.2em] text-white/70" x-text="app.extendedProps.service"></p>
                                </div>
                                <span class="material-symbols-outlined text-white/30 group-hover:text-white transition-colors text-sm">open_in_new</span>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Detail -->
    <div id="event-detail" class="fixed right-0 top-[80px] bottom-0 w-96 bg-white border-l border-zinc-200 shadow-2xl z-40 translate-x-full transition-transform duration-500 p-12 overflow-y-auto">
        <template x-if="activeTicket">
            <div>
                <div class="flex justify-between items-start mb-12">
                    <div :class="'px-3 py-1 text-[8px] font-black uppercase tracking-widest ' + (activeTicket.status === 'paid' ? 'bg-green-100 text-green-700' : 'bg-black text-white')" x-text="activeTicket.status"></div>
                    <button @click="closeDetail()" class="text-zinc-300 hover:text-black transition-colors">
                        <span class="material-symbols-outlined text-xl">close</span>
                    </button>
                </div>

                <h3 class="text-3xl font-display font-black uppercase tracking-tight text-black mb-2" x-text="activeTicket.customer"></h3>
                <p class="text-xs font-black uppercase tracking-widest text-zinc-400 mb-12" x-text="activeTicket.service"></p>

                <div class="space-y-8">
                    <div class="flex items-center gap-6">
                        <div class="w-10 h-10 bg-zinc-50 flex items-center justify-center border border-zinc-100">
                            <span class="material-symbols-outlined text-zinc-400 text-sm">schedule</span>
                        </div>
                        <div>
                            <p class="text-[9px] font-black uppercase tracking-widest text-zinc-300">Sequence Timing</p>
                            <p class="text-xs font-black text-black uppercase" x-text="activeTicket.time"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <div class="w-10 h-10 bg-zinc-50 flex items-center justify-center border border-zinc-100">
                            <span class="material-symbols-outlined text-zinc-400 text-sm">call</span>
                        </div>
                        <div>
                            <p class="text-[9px] font-black uppercase tracking-widest text-zinc-300">Contact Coordinate</p>
                            <p class="text-xs font-mono text-black" x-text="activeTicket.phone"></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <div class="w-10 h-10 bg-zinc-50 flex items-center justify-center border border-zinc-100">
                            <span class="material-symbols-outlined text-zinc-400 text-sm">payments</span>
                        </div>
                        <div>
                            <p class="text-[9px] font-black uppercase tracking-widest text-zinc-300">Investment</p>
                            <p class="text-xl font-black text-black font-mono" x-text="activeTicket.price"></p>
                        </div>
                    </div>
                </div>

                <div class="mt-16 pt-12 border-t border-zinc-100" x-show="activeTicket.status === 'booked' || activeTicket.status === 'processing'">
                    <button @click="@this.call('triggerPayment', activeTicket.groupId)" 
                            class="w-full py-6 text-[10px] font-black uppercase tracking-[0.3em] bg-black text-white hover:bg-zinc-800 transition-all">
                        Initialize Payment
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- QR Modal -->
    @if($qrData)
    <div class="fixed inset-0 bg-black/80 backdrop-blur-sm z-[100] flex items-center justify-center p-6">
        <div class="bg-white max-w-sm w-full p-12 pro-card text-center relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-black"></div>
            <h2 class="text-xl font-display font-black uppercase tracking-tight mb-8">Secure Payment</h2>
            
            <div class="bg-zinc-50 p-8 border border-zinc-100 mb-8">
                <img src="{{ $qrData['qr_string'] }}" alt="QRIS" class="mx-auto w-full h-auto" />
            </div>
            
            <p class="text-[10px] font-black uppercase tracking-widest text-zinc-400 mb-12 italic">
                EXPIRES: {{ \Carbon\Carbon::parse($qrData['expire_time'])->format('H:i') }}
            </p>

            <div class="flex flex-col gap-4">
                @if(config('midtrans.dummy_mode'))
                    <button wire:click="simulatePaymentSuccess('{{ $activeGroupId }}')" class="w-full py-5 bg-green-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-green-700 transition-all">
                        Sudah Bayar (Simulate)
                    </button>
                @endif
                <button wire:click="regenerateQr('{{ $activeGroupId }}')" class="w-full py-5 bg-black text-white text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all">
                    Regenerate QR
                </button>
                <button wire:click="dismissQr" class="w-full py-5 bg-zinc-100 text-black text-[10px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all">
                    Dismiss
                </button>
            </div>
        </div>
    </div>
    @endif

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #fff; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #18181b; }
    </style>
</div>
