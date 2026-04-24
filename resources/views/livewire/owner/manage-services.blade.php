<div class="w-full">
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

    <div class="mb-16 flex justify-between items-center">
        <h3 class="text-3xl font-black uppercase tracking-tighter">Services</h3>
        <button wire:click="$toggle('showAddForm')" class="bg-black text-white px-8 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all">
            + Add Service
        </button>
    </div>

    @if($showAddForm)
        <div class="pro-card p-12 mb-16 animate-in fade-in slide-in-from-top-4 duration-500 border-2 border-black">
            <h4 class="text-xs font-black uppercase tracking-[0.3em] mb-8">Add Service</h4>
            <form wire:submit="addService" class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-black/60">Service Name</label>
                    <input type="text" wire:model="newName" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-lg font-black uppercase focus:border-black focus:ring-0">
                    @error('newName') <span class="text-red-600 text-[10px] uppercase font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-2" x-data="{ 
                    raw: @entangle('newPrice'),
                    display: '',
                    format(v) { 
                        if (!v) return '';
                        let num = v.toString().replace(/\D/g, '');
                        return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); 
                    }
                }" x-init="display = format(raw ? raw.toString().split('.')[0] : '')">
                    <label class="text-[10px] font-black uppercase tracking-widest text-black/60">Price (IDR)</label>
                    <div class="relative">
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 text-lg font-black text-black/20">Rp</span>
                        <input type="text" x-model="display" @input="display = format($event.target.value); raw = display.replace(/\D/g, '')" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 pl-10 text-lg font-black focus:border-black focus:ring-0">
                    </div>
                    @error('newPrice') <span class="text-red-600 text-[10px] uppercase font-bold">{{ $message }}</span> @enderror
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black uppercase tracking-widest text-black/60">Duration (Hours)</label>
                    <select wire:model="newDuration" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-lg font-black focus:border-black focus:ring-0 appearance-none cursor-pointer">
                        <option value="1">1 Hour</option>
                        <option value="2">2 Hours</option>
                        <option value="3">3 Hours</option>
                        <option value="4">4 Hours</option>
                    </select>
                </div>
                <div class="md:col-span-3 pt-6 flex gap-4">
                    <button type="submit" class="bg-black text-white px-12 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all">Add</button>
                    <button type="button" wire:click="$set('showAddForm', false)" class="bg-zinc-100 text-black px-12 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all">Close</button>
                </div>
            </form>
        </div>
    @endif

    <div class="mb-16">
        <h4 class="text-xs font-black uppercase tracking-[0.3em] mb-10 text-black/40">Haircut Artisan Rates</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($barbers as $barber)
                <div class="pro-card p-8 bg-zinc-50 border border-zinc-100 flex flex-col items-center group">
                    <div class="w-20 h-20 rounded-full border border-zinc-200 p-1 mb-4 overflow-hidden grayscale group-hover:grayscale-0 transition-all">
                        @if($barber->photo_path)
                            <img src="{{ Storage::url($barber->photo_path) }}" class="w-full h-full object-cover rounded-full">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-white rounded-full">
                                <span class="text-xl font-black text-zinc-200">{{ substr($barber->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                    <h5 class="text-lg font-display font-black uppercase tracking-tight text-black mb-1">{{ $barber->name }}</h5>
                    <span class="text-[8px] font-black bg-black text-white px-2 py-0.5 uppercase tracking-widest mb-4">{{ $barber->barber_title ?: 'Standard' }}</span>
                    
                    <div class="w-full border-t border-zinc-200 pt-6 mt-4 space-y-4">
                        <div class="flex justify-between items-baseline">
                            <p class="text-[9px] font-black text-black/40 uppercase tracking-widest">Premium Rate</p>
                            <p class="text-2xl font-black text-black">Rp {{ number_format($barber->base_price ?: 0, 0, ',', '.') }}</p>
                        </div>
                        <a href="{{ route('owner.barbers.edit', $barber->id) }}?from=services" class="w-full py-3 bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] hover:bg-zinc-800 transition-all flex items-center justify-center gap-3">
                            <span class="material-symbols-outlined text-sm">person_edit</span>
                            <span>Edit Profile</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="mb-16">
        <h4 class="text-xs font-black uppercase tracking-[0.3em] mb-10 text-black/40">Technical Services</h4>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
                @if($service->id == 1) @continue @endif
                <div class="pro-card p-8 md:p-12 bg-white flex flex-col justify-between group relative overflow-hidden">
                    <button wire:click="deleteService({{ $service->id }})" wire:confirm="Are you sure? This service will be purged." class="absolute top-4 right-4 text-black/20 hover:text-red-600 transition-colors">
                        <span class="material-symbols-outlined text-lg">delete</span>
                    </button>
                    <div>
                        <div class="flex justify-between items-start mb-8">
                            <div class="w-12 h-12 bg-zinc-50 flex items-center justify-center">
                                @php
                                    $icon = 'design_services';
                                    $lowerName = strtolower($service->name);
                                    if(str_contains($lowerName, 'haircut')) $icon = 'content_cut';
                                    elseif(str_contains($lowerName, 'color')) $icon = 'palette';
                                    elseif(str_contains($lowerName, 'down perm') || str_contains($lowerName, 'perm')) $icon = 'waves';
                                    elseif(str_contains($lowerName, 'shave')) $icon = 'content_cut';
                                    elseif(str_contains($lowerName, 'treatment')) $icon = 'medical_services';
                                @endphp
                                <span class="material-symbols-outlined text-black/40">
                                    {{ $icon }}
                                </span>
                            </div>
                        </div>
                        
                        <h4 class="text-xl font-display font-black uppercase tracking-tight text-black mb-1">{{ $service->name }}</h4>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-black/60 mb-8">{{ $service->duration_hours }} Hour Sequence</p>
                    </div>

                    @if($editingId === $service->id)
                        <div class="space-y-6 pt-8 border-t border-zinc-100 animate-in slide-in-from-bottom-4 duration-300" 
                             x-data="{ 
                                raw: @entangle('editingPrice'),
                                display: '',
                                format(v) { 
                                    if (!v) return '';
                                    let num = v.toString().replace(/\D/g, '');
                                    return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); 
                                }
                             }" x-init="display = format(raw ? raw.toString().split('.')[0] : '')">
                            <div class="relative">
                                <span class="absolute left-0 top-1/2 -translate-y-1/2 text-xl font-black text-black/20">Rp</span>
                                <input type="text" x-model="display" @input="display = format($event.target.value); raw = display.replace(/\D/g, '')" class="w-full border-0 border-b-2 border-black bg-transparent py-4 pl-12 text-2xl font-black focus:ring-0 transition-all">
                            </div>
                            <div class="flex gap-4">
                                <button wire:click="updatePrice" class="flex-grow py-4 bg-black text-white text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all">
                                    Sync Rate
                                </button>
                                <button wire:click="cancelEdit" class="px-6 py-4 bg-zinc-100 text-black text-[10px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all">
                                    <span class="material-symbols-outlined text-sm">close</span>
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col gap-6 pt-8 border-t border-zinc-100 mt-auto">
                            <div class="flex justify-between items-baseline">
                                <p class="text-[9px] font-black uppercase tracking-widest text-black/40">Global Rate</p>
                                <p class="text-3xl font-black text-black">Rp {{ number_format($service->price, 0, ',', '.') }}</p>
                            </div>
                            <button wire:click="startEdit({{ $service->id }}, {{ $service->price }})" class="w-full py-4 bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] hover:bg-zinc-800 transition-all flex items-center justify-center gap-3 shadow-[6px_6px_0px_0px_rgba(0,0,0,0.05)] active:shadow-none active:translate-x-[2px] active:translate-y-[2px]">
                                <span class="material-symbols-outlined text-sm">tune</span>
                                <span>Manage Rate</span>
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
