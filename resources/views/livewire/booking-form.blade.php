<div class="w-full">
    @if (session()->has('error'))
        <div class="p-6 mb-12 text-sm text-red-800 bg-red-50 border border-red-200 uppercase tracking-widest font-bold" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if($step === 1)
        <!-- Step 1: Select Your Craft -->
        <div class="animate-in fade-in duration-1000 relative min-h-[800px] bg-zinc-50/30 -mt-12 md:-mt-20">
            <!-- Clotheslines -->
            <div class="absolute inset-0 pointer-events-none flex flex-col justify-around py-20 md:py-32 px-10">
                <div class="w-full h-[1px] bg-zinc-300 shadow-sm"></div>
                <div class="w-full h-[1px] bg-zinc-300 shadow-sm"></div>
                <div class="w-full h-[1px] bg-zinc-300 shadow-sm"></div>
            </div>

            <header class="relative z-10 mb-8 md:mb-12 text-center pt-2 md:pt-4">
                <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tighter leading-none mb-2">
                    CHOOSE YOUR<br/>BARBER
                </h1>
                <div class="flex items-center justify-center gap-4">
                    <span class="w-8 h-[2px] bg-black"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.4em] text-black">Artisan Selection</span>
                    <span class="w-8 h-[2px] bg-black"></span>
                </div>
            </header>

            <div class="relative z-10 flex flex-col gap-24 md:gap-48 overflow-x-auto pb-20 no-scrollbar">
                @php
                    $chunks = $barbers->chunk(3);
                @endphp

                @foreach($chunks as $row)
                    <div class="flex justify-center md:justify-around items-start min-w-max md:min-w-0">
                        @foreach($row as $index => $barber)
                            @include('livewire.partials.barber-player-card', ['barber' => $barber, 'index' => $index])
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        <style>
            .no-scrollbar::-webkit-scrollbar { display: none; }
            .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        </style>

    @elseif($step === 2)
        <!-- Step 2: Select Service -->
        <div class="animate-in fade-in duration-700">
            <div class="mb-20">
                <div class="flex items-center gap-4 mb-6">
                    <button wire:click="previousStep" class="text-black/40 hover:text-black transition-colors">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-black/40">Step 02 / 04</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tighter mb-4">Refine Your Choice</h1>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/60">SELECT UP TO 3 SERVICES FOR PRECISION EXECUTION</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
                @foreach($services as $service)
                    @php 
                        $price = $service->price;
                        if($service->id == 1) {
                            $b = collect($barbers)->firstWhere('id', $selectedBarberId);
                            if($b && $b->base_price > 0) $price = $b->base_price;
                        }
                    @endphp
                    <div wire:click="toggleService({{ $service->id }})" class="group cursor-pointer border-2 border-black p-8 transition-all duration-300 {{ in_array($service->id, $selectedServices) ? 'bg-black text-white' : 'bg-white text-black hover:bg-zinc-50 shadow-[10px_10px_0px_0px_rgba(0,0,0,0.05)]' }}">
                        <div class="flex justify-between items-start mb-10">
                            <h3 class="text-2xl font-black uppercase tracking-tight">{{ $service->name }}</h3>
                            <div class="w-7 h-7 border-2 {{ in_array($service->id, $selectedServices) ? 'border-white bg-white' : 'border-black' }} flex items-center justify-center">
                                @if(in_array($service->id, $selectedServices))
                                    <span class="material-symbols-outlined text-black text-base font-black">check</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex justify-between items-end">
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest mb-2 {{ in_array($service->id, $selectedServices) ? 'text-white/60' : 'text-black/60' }}">Investment</p>
                                <p class="text-2xl font-black tabular-nums">Rp {{ number_format($price, 0, ',', '.') }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[10px] font-black uppercase tracking-widest mb-2 {{ in_array($service->id, $selectedServices) ? 'text-white/60' : 'text-black/60' }}">Sequence</p>
                                <p class="text-2xl font-black uppercase">{{ $service->duration_hours }} HOUR</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button wire:click="goToStep3" class="px-14 py-7 bg-black text-white text-[10px] font-black uppercase tracking-[0.4em] hover:bg-zinc-800 transition-all duration-300 {{ empty($selectedServices) ? 'opacity-20 cursor-not-allowed' : '' }}" {{ empty($selectedServices) ? 'disabled' : '' }}>
                    Proceed to Schedule
                </button>
            </div>
        </div>

    @elseif($step === 3)
        <!-- Step 3: Select Date & Time -->
        <div class="animate-in fade-in duration-700">
            <div class="mb-20">
                <div class="flex items-center gap-4 mb-6">
                    <button wire:click="previousStep" class="text-black/40 hover:text-black transition-colors">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-black/40">Step 03 / 04</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tighter mb-4">Secure the Slot</h1>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/60">SELECT YOUR PREFERRED TIMELINE</p>
            </div>

            <!-- Calendar -->
            <div class="mb-20">
                <p class="text-[14px] font-black uppercase tracking-[0.2em] mb-10 border-b-2 border-black pb-4 inline-block">Calendar Overview</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-4">
                    @foreach($availableDates as $date)
                        @php $carbonDate = \Carbon\Carbon::parse($date); @endphp
                        <div wire:click="selectDate('{{ $date }}')" 
                             class="cursor-pointer border-2 p-8 flex flex-col items-center transition-all duration-300 {{ $selectedDate === $date ? 'bg-black text-white border-black shadow-[10px_10px_0px_0px_rgba(0,0,0,0.1)]' : 'bg-white text-black border-black/10 hover:border-black' }}">
                            <span class="text-[10px] font-black uppercase mb-3 {{ $selectedDate === $date ? 'text-white/60' : 'text-black/40' }}">{{ $carbonDate->format('D') }}</span>
                            <span class="text-4xl font-black mb-1">{{ $carbonDate->format('d') }}</span>
                            <span class="text-[12px] font-black uppercase {{ $selectedDate === $date ? 'text-white' : 'text-black' }}">{{ $carbonDate->format('M') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($selectedDate)
                <div class="animate-in slide-in-from-top-4 duration-500">
                    <p class="text-[14px] font-black uppercase tracking-[0.2em] mb-10 border-b-2 border-black pb-4 inline-block">Available Timeline</p>
                    @if(empty($availableSlots))
                        <div class="border-2 border-black border-dashed p-16 text-center">
                            <p class="text-[12px] font-black text-black/30 uppercase tracking-[0.3em]">No availability for this sequence</p>
                        </div>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-6">
                            @foreach($availableSlots as $slot)
                                <button wire:click="$set('selectedTime', '{{ $slot }}')" 
                                     class="py-8 border-2 font-black text-xl tabular-nums transition-all duration-300 {{ $selectedTime === $slot ? 'bg-black text-white border-black shadow-[10px_10px_0px_0px_rgba(0,0,0,0.1)]' : 'bg-white text-black border-black/10 hover:border-black' }}">
                                    {{ $slot }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <div class="flex justify-end mt-24">
                <button wire:click="goToStep4" class="px-14 py-7 bg-black text-white text-[10px] font-black uppercase tracking-[0.4em] hover:bg-zinc-800 transition-all duration-300 {{ !$selectedTime ? 'opacity-20 cursor-not-allowed' : '' }}" {{ !$selectedTime ? 'disabled' : '' }}>
                    Review Booking
                </button>
            </div>
        </div>

    @elseif($step === 4)
        <!-- Step 4: Finalize -->
        <div class="animate-in fade-in duration-700">
            <div class="mb-20">
                <div class="flex items-center gap-4 mb-6">
                    <button wire:click="previousStep" class="text-black/40 hover:text-black transition-colors">
                        <span class="material-symbols-outlined">arrow_back</span>
                    </button>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-black/40">Step 04 / 04</span>
                </div>
                <h1 class="text-4xl md:text-6xl font-black uppercase tracking-tighter mb-4">Finalize Detail</h1>
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/60">COMPLETE YOUR PROFILE FOR THE APPOINTMENT</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-24">
                <div class="space-y-16">
                    <div class="space-y-6">
                        <label class="text-[10px] font-black uppercase tracking-[0.3em] text-black block">Identification</label>
                        <input type="text" wire:model="customerName" class="w-full border-0 border-b-2 border-black py-5 focus:ring-0 text-3xl uppercase font-black placeholder:text-black/5" placeholder="FULL NAME">
                        @error('customerName') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="space-y-6">
                        <label class="text-[10px] font-black uppercase tracking-[0.3em] text-black block">Digital Coordinates</label>
                        <input type="email" wire:model="customerEmail" class="w-full border-0 border-b-2 border-black py-5 focus:ring-0 text-3xl uppercase font-black placeholder:text-black/5" placeholder="EMAIL ADDRESS">
                        @error('customerEmail') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="space-y-6">
                        <label class="text-[10px] font-black uppercase tracking-[0.3em] text-black block">Communication Link</label>
                        <input type="text" wire:model="customerPhone" class="w-full border-0 border-b-2 border-black py-5 focus:ring-0 text-3xl uppercase font-black placeholder:text-black/5" placeholder="0812...">
                        <p class="text-[10px] font-bold uppercase tracking-widest opacity-30">Format: Standard (e.g., 08123456789)</p>
                        @error('customerPhone') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="bg-black text-white p-16 shadow-[20px_20px_0px_0px_rgba(0,0,0,0.05)]">
                    <p class="text-[14px] font-black uppercase tracking-[0.4em] mb-12 border-b border-white pb-6">Appointment Synopsis</p>
                    <div class="space-y-12">
                        <div>
                            <p class="text-[12px] font-black uppercase text-white/60 tracking-widest mb-4">Timeline</p>
                            <p class="text-3xl font-black uppercase leading-none">{{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}</p>
                            <p class="text-5xl font-black mt-4 text-white">{{ $selectedTime }}</p>
                        </div>
                        <div>
                            <p class="text-[12px] font-black uppercase text-white/60 tracking-widest mb-4">Barber</p>
                            <p class="text-3xl font-black uppercase">{{ collect($barbers)->firstWhere('id', $selectedBarberId)->name }}</p>
                        </div>
                        <div>
                            <p class="text-[12px] font-black uppercase text-white/60 tracking-widest mb-6">Services</p>
                            <div class="space-y-4">
                                @foreach(collect($services)->whereIn('id', $selectedServices) as $srv)
                                    @php 
                                        $price = $srv->price;
                                        if($srv->id == 1) {
                                            $b = collect($barbers)->firstWhere('id', $selectedBarberId);
                                            if($b && $b->base_price > 0) $price = $b->base_price;
                                        }
                                    @endphp
                                    <div class="flex justify-between items-baseline border-b border-white/10 pb-4">
                                        <p class="text-xl font-black uppercase">{{ $srv->name }}</p>
                                        <p class="font-mono text-base font-black text-white/80">Rp {{ number_format($price, 0, ',', '.') }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="pt-10">
                            <button wire:click="submitBooking" class="w-full py-8 bg-white text-black text-[11px] font-black uppercase tracking-[0.5em] hover:bg-zinc-200 transition-all flex justify-center items-center gap-4">
                                <span>Execute Booking</span>
                                <svg wire:loading wire:target="submitBooking" class="animate-spin h-4 w-4 text-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @elseif($step === 5)
        <!-- Success / Payment Step -->
        <div class="animate-in fade-in duration-1000 max-w-4xl mx-auto py-20 px-8">
            <div class="text-center md:text-left">
                @if(session()->has('payment_success'))
                    <div class="p-6 mb-12 text-sm text-green-800 bg-green-50 border border-green-200 uppercase tracking-widest font-bold" role="alert">
                        {{ session('payment_success') }}
                    </div>
                @endif

                <!-- Status Icon -->
                <div class="inline-flex items-center justify-center w-20 h-20 border-4 border-black rounded-full mb-12">
                    <span class="material-symbols-outlined text-4xl font-black">
                        {{ session()->has('payment_success') ? 'verified' : 'payments' }}
                    </span>
                </div>

                <!-- Header -->
                <h1 class="text-5xl md:text-7xl font-black uppercase mb-6 tracking-tighter leading-none">
                    Appointment<br/>
                    <span class="italic font-light opacity-20">{{ session()->has('payment_success') ? 'Paid' : 'Awaiting Payment' }}</span>
                </h1>
                
                <p class="text-sm md:text-base font-bold text-black/50 uppercase tracking-widest mb-12 max-w-lg leading-relaxed">
                    {{ session()->has('payment_success') ? 'Your payment has been received. See you at the studio!' : 'Your slot is temporarily locked. Please scan the QRIS below to finalize your booking.' }}
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-start">
                    <!-- Reference Card -->
                    <div class="bg-zinc-50 border-2 border-black p-8 md:p-12 relative overflow-hidden group">
                        <p class="text-[10px] font-black uppercase tracking-[0.5em] mb-6 text-black/40">Reference Sequence</p>
                        <p class="text-xl md:text-2xl font-mono font-bold tracking-tight text-black break-all leading-tight">
                            {{ $successGroupId }}
                        </p>
                    </div>

                    @if(!session()->has('payment_success') && $qrString)
                        <!-- QR Code Section -->
                        <div class="flex flex-col items-center md:items-start gap-6">
                            <div class="bg-white p-4 border-2 border-black shadow-[10px_10px_0px_0px_rgba(0,0,0,1)]">
                                <img src="{{ $qrString }}" alt="QRIS Payment" class="w-48 h-48">
                            </div>
                            <p class="text-[10px] font-black uppercase tracking-widest text-black/40">Expires: {{ \Carbon\Carbon::parse($qrExpireTime)->format('H:i:s') }}</p>

                            @if($isDummyPayment)
                                <button wire:click="simulatePaymentSuccess" class="bg-black text-white px-8 py-4 text-[10px] font-black uppercase tracking-[0.3em] hover:bg-zinc-800 transition-all shadow-[10px_10px_0px_0px_rgba(0,0,0,0.1)]">
                                    Sudah Bayar (Simulate)
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Action -->
                <div class="mt-20 pt-12 border-t border-black/10">
                    <button onclick="window.location.reload()" class="inline-flex items-center gap-4 text-[12px] font-black uppercase tracking-[0.4em] border-b-2 border-black pb-2 hover:opacity-50 transition-opacity">
                        <span>Create New Booking</span>
                        <span class="material-symbols-outlined text-sm">arrow_forward</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
