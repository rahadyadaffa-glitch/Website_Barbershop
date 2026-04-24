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

    @if($showAddForm)
        <!-- Induction Form -->
        <div class="animate-in fade-in duration-500">
            <div class="flex justify-between items-end mb-16 border-b border-black pb-8">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/60 mb-2">Personnel Induction</p>
                    <h3 class="text-2xl font-display font-black uppercase tracking-tight">New Barber Entry</h3>
                </div>
                <button wire:click="toggleAddForm" class="text-[10px] font-black uppercase tracking-widest text-black border-b-2 border-black pb-1 hover:opacity-50 transition-opacity">
                    Cancel and Return
                </button>
            </div>

            <div class="max-w-3xl mx-auto pro-card p-8 md:p-16">
                <form wire:submit="addBarber" class="space-y-12">
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Barber Name</label>
                        <input type="text" wire:model="name" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black uppercase focus:border-black focus:ring-0 transition-all">
                        @error('name') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Contact Email</label>
                        <input type="email" wire:model="email" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black focus:border-black focus:ring-0 transition-all">
                        @error('email') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Security Password</label>
                        <input type="password" wire:model="password" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black focus:border-black focus:ring-0 transition-all">
                        @error('password') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4" x-data="{ 
                        raw: @entangle('base_price'),
                        display: '',
                        format(v) { 
                            if (!v) return '';
                            let num = v.toString().replace(/\D/g, '');
                            return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); 
                        }
                    }" x-init="display = format(raw ? raw.toString().split('.')[0] : '')">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Barber Premium Rate (Haircut Price)</label>
                        <div class="relative">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 text-2xl font-black text-black/20">Rp</span>
                            <input type="text" x-model="display" @input="display = format($event.target.value); raw = display.replace(/\D/g, '')" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 pl-12 text-2xl font-black focus:border-black focus:ring-0 transition-all" placeholder="0">
                        </div>
                        @error('base_price') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Assigned Rank</label>
                        <select wire:model="barber_title" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black uppercase focus:border-black focus:ring-0 transition-all appearance-none cursor-pointer">
                            <option value="">Select Rank</option>
                            <option value="Head Barber">Head Barber</option>
                            <option value="Senior Barber">Senior Barber</option>
                            <option value="Junior Barber">Junior Barber</option>
                        </select>
                        @error('barber_title') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Profile Portrait</label>
                        <input type="file" wire:model="photo" class="w-full text-xs font-bold uppercase tracking-widest text-zinc-400 file:mr-4 file:py-4 file:px-8 file:border file:border-zinc-200 file:bg-zinc-50 file:text-black file:font-black file:uppercase file:text-[10px] file:tracking-widest hover:file:bg-black hover:file:text-white transition-all cursor-pointer">
                        @error('photo') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="pt-12">
                        <button type="submit" class="w-full py-8 bg-black text-white text-[10px] font-black uppercase tracking-[0.4em] hover:bg-zinc-800 transition-all flex justify-center items-center gap-4">
                            <span>Execute Induction</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    @elseif($showEditForm)
        <!-- Edit Form -->
        <div class="animate-in fade-in duration-500">
            <div class="mb-12">
                @php
                    $returnUrl = request()->query('from') === 'services' ? route('owner.services') : route('owner.barbers');
                @endphp
                <a href="{{ $returnUrl }}" class="inline-flex items-center gap-3 text-[10px] font-black uppercase tracking-[0.3em] text-black/40 hover:text-black transition-colors group">
                    <span class="material-symbols-outlined text-sm transition-transform group-hover:-translate-x-2">arrow_back</span>
                    <span>Return to {{ request()->query('from') === 'services' ? 'Services' : 'Roster' }}</span>
                </a>
            </div>

            <div class="mb-16 border-b border-black pb-8">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/60 mb-2">Personnel Adjustment</p>
                <h3 class="text-2xl font-display font-black uppercase tracking-tight">Edit Barber Profile</h3>
            </div>

            <div class="max-w-3xl mx-auto pro-card p-8 md:p-16">
                <form wire:submit="updateBarber" class="space-y-12">
                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Barber Name</label>
                        <input type="text" wire:model="edit_name" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black uppercase focus:border-black focus:ring-0 transition-all">
                        @error('edit_name') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Contact Email</label>
                        <input type="email" wire:model="edit_email" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black focus:border-black focus:ring-0 transition-all">
                        @error('edit_email') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4" x-data="{ 
                        raw: @entangle('edit_base_price'),
                        display: '',
                        format(v) { 
                            if (!v) return '';
                            let num = v.toString().replace(/\D/g, '');
                            return num.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); 
                        }
                    }" x-init="display = format(raw ? raw.toString().split('.')[0] : '')">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Barber Premium Rate (Haircut Price)</label>
                        <div class="relative">
                            <span class="absolute left-0 top-1/2 -translate-y-1/2 text-2xl font-black text-black/20">Rp</span>
                            <input type="text" x-model="display" @input="display = format($event.target.value); raw = display.replace(/\D/g, '')" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 pl-12 text-2xl font-black focus:border-black focus:ring-0 transition-all" placeholder="0">
                        </div>
                        @error('edit_base_price') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Assigned Rank</label>
                        <select wire:model="edit_barber_title" class="w-full border-0 border-b border-zinc-200 bg-transparent py-4 text-2xl font-black uppercase focus:border-black focus:ring-0 transition-all appearance-none cursor-pointer">
                            <option value="">Select Rank</option>
                            <option value="Head Barber">Head Barber</option>
                            <option value="Senior Barber">Senior Barber</option>
                            <option value="Junior Barber">Junior Barber</option>
                        </select>
                        @error('edit_barber_title') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-4">
                        <label class="text-xs font-black uppercase tracking-widest text-black">Profile Photo (Optional Update)</label>
                        <input type="file" wire:model="edit_photo" class="w-full text-sm text-zinc-500 file:mr-4 file:py-3 file:px-6 file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-zinc-100 file:text-black hover:file:bg-zinc-200 cursor-pointer">
                        @error('edit_photo') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest">{{ $message }}</span> @enderror
                        
                        @if ($edit_photo)
                            <div class="mt-4">
                                <p class="text-[10px] font-black uppercase tracking-widest text-black/40 mb-2">New Photo Preview:</p>
                                <img src="{{ $edit_photo->temporaryUrl() }}" class="w-32 h-32 object-cover rounded-sm border-2 border-black">
                            </div>
                        @endif
                    </div>

                    <div class="pt-12">
                        <button type="submit" class="w-full py-8 bg-black text-white text-[10px] font-black uppercase tracking-[0.4em] hover:bg-zinc-800 transition-all flex justify-center items-center gap-4">
                            <span>Execute Adjustment</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

    @else
        <!-- Roster View -->
        <div class="animate-in fade-in duration-500">
            <div class="mb-12">
                <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/60 mb-2">Personnel Roster</p>
                <h3 class="text-3xl font-display font-black uppercase tracking-tight">Barber Management</h3>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-8">
                <div class="flex flex-col md:flex-row items-center gap-6 w-full md:w-auto">
                    @if($view === 'resigned')
                        <div class="flex bg-white border border-zinc-200 p-1">
                            <select wire:model.live="filterMonth" class="border-0 bg-transparent text-[10px] font-black uppercase tracking-widest pl-4 pr-10 py-2 focus:ring-0 cursor-pointer">
                                <option value="">Month</option>
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}">{{ date('F', mktime(0, 0, 0, $i, 1)) }}</option>
                                @endfor
                            </select>
                            <div class="w-[1px] bg-zinc-200"></div>
                            <div class="min-w-[120px] flex-shrink-0">
                                <select wire:model.live="filterYear" class="w-full border-0 bg-transparent text-[10px] font-black uppercase tracking-widest px-4 py-2 focus:ring-0 cursor-pointer">
                                    @for($y = date('Y'); $y >= 2024; $y--)
                                        <option value="{{ $y }}">{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                    @endif
                    <div class="flex bg-zinc-100 p-1 rounded-sm border border-zinc-200">
                        <button wire:click="$set('view', 'active')" class="px-6 py-3 text-[10px] font-black uppercase tracking-widest transition-all {{ $view === 'active' ? 'bg-white text-black shadow-sm' : 'text-zinc-400 hover:text-black' }}">Active</button>
                        <button wire:click="$set('view', 'resigned')" class="px-6 py-3 text-[10px] font-black uppercase tracking-widest transition-all {{ $view === 'resigned' ? 'bg-white text-black shadow-sm' : 'text-zinc-400 hover:text-black' }}">Resigned</button>
                    </div>
                </div>

                <div class="flex flex-col md:flex-row items-center gap-4 w-full md:w-auto">
                    <div class="relative w-full md:w-64">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 material-symbols-outlined text-black/20 text-lg">search</span>
                        <input type="text" wire:model.live="search" placeholder="SEARCH..." class="w-full pl-12 pr-4 py-3 bg-zinc-50 border-2 border-black/5 focus:border-black focus:ring-0 text-[10px] font-black tracking-widest uppercase transition-all">
                    </div>
                    <button wire:click="toggleAddForm" class="bg-black text-white px-8 py-4 text-[10px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all flex items-center gap-4 w-full md:w-auto justify-center">
                        <span class="material-symbols-outlined text-sm">add</span>
                        <span>New Barber</span>
                    </button>
                </div>
            </div>

            @if($view === 'resigned' && $barbers->isEmpty())
                <div class="py-32 text-center border-2 border-dashed border-zinc-100">
                    <p class="text-[10px] font-black uppercase tracking-[0.3em] text-black/20">No Resigned Personnel Records Found</p>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($barbers as $barber)
                    <div class="pro-card group bg-white hover:border-black transition-all overflow-hidden flex flex-col">
                        <div class="p-8 flex flex-col items-center">
                            <div class="w-32 h-32 rounded-full border border-zinc-100 p-1 overflow-hidden mb-6 relative">
                                @if($barber->photo_path)
                                    <img src="{{ Storage::url($barber->photo_path) }}" class="w-full h-full object-cover grayscale group-hover:scale-110 transition-transform duration-700 rounded-full">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-zinc-50 rounded-full">
                                        <span class="text-4xl font-display font-black text-zinc-200">{{ substr($barber->name, 0, 1) }}</span>
                                    </div>
                                @endif
                            </div>
                            <h4 class="text-xl font-display font-black uppercase tracking-tight mb-1 text-black">{{ $barber->name }}</h4>
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-0.5 bg-zinc-100 text-black text-[8px] font-black uppercase tracking-widest">{{ $barber->barber_title ?: 'Standard' }}</span>
                            </div>
                            <p class="text-[10px] font-bold uppercase tracking-widest text-black/60 mb-8">{{ $barber->email }}</p>
                            
                             <div class="flex flex-col gap-3 w-full">
                                @if($view === 'active')
                                    <a href="{{ route('owner.barber-analysis', $barber) }}" wire:navigate class="w-full py-4 bg-black text-white text-[10px] font-black uppercase tracking-[0.2em] text-center hover:bg-zinc-800 transition-all flex items-center justify-center gap-3 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.1)]">
                                        <span class="material-symbols-outlined text-sm">analytics</span>
                                        <span>ANALYZE PERFORMANCE</span>
                                    </a>
                                    
                                    <div class="grid grid-cols-2 gap-3">
                                        <button wire:click="editBarber({{ $barber->id }})" class="py-3 bg-zinc-100 text-black text-[9px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all flex items-center justify-center gap-2">
                                            <span class="material-symbols-outlined text-xs">edit_square</span>
                                            <span>Edit Profile</span>
                                        </button>
                                        <button wire:click="confirmResign({{ $barber->id }})" class="py-3 bg-orange-50 text-orange-700 border border-orange-200 text-[9px] font-black uppercase tracking-widest hover:bg-orange-600 hover:text-white transition-all flex items-center justify-center gap-2">
                                            <span class="material-symbols-outlined text-xs">logout</span>
                                            <span>Mark Resign</span>
                                        </button>
                                    </div>
                                    
                                    <button wire:click="confirmPurge({{ $barber->id }})" class="w-full py-3 bg-red-50 text-red-600 border border-red-200 text-[9px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all flex items-center justify-center gap-2">
                                        <span class="material-symbols-outlined text-sm">delete_forever</span>
                                        <span>Purge Record</span>
                                    </button>
                                @else
                                    <a href="{{ route('owner.barber-analysis', $barber) }}?view={{ $view }}" wire:navigate class="w-full py-4 bg-zinc-100 text-black text-[10px] font-black uppercase tracking-[0.2em] text-center hover:bg-zinc-200 transition-all flex items-center justify-center gap-3">
                                        <span class="material-symbols-outlined text-sm">history</span>
                                        <span>View Analysis History</span>
                                    </a>
                                    
                                    <div class="grid grid-cols-2 gap-3">
                                        <button wire:click="restoreBarber({{ $barber->id }})" class="py-3 bg-black text-white text-[9px] font-black uppercase tracking-widest hover:bg-zinc-800 transition-all flex items-center justify-center gap-2">
                                            <span class="material-symbols-outlined text-xs">settings_backup_restore</span>
                                            <span>Reactivate</span>
                                        </button>
                                        <button wire:click="confirmPurge({{ $barber->id }})" class="py-3 bg-red-50 text-red-700 border border-red-200 text-[9px] font-black uppercase tracking-widest hover:bg-red-600 hover:text-white transition-all flex items-center justify-center gap-2">
                                            <span class="material-symbols-outlined text-xs">delete_forever</span>
                                            <span>Purge Record</span>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Action Confirmation Modal -->
    @if($confirmingAction)
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-center justify-center p-6 animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-xl p-12 pro-card relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-2 {{ $confirmingAction === 'resign' ? 'bg-orange-500' : 'bg-red-600' }}"></div>
                
                <h3 class="text-2xl font-display font-black uppercase tracking-tight text-black mb-4">
                    {{ $confirmingAction === 'resign' ? 'Confirm Resignation' : 'Permanent Purge' }}
                </h3>

                @php $targetBarber = \App\Models\User::withTrashed()->find($confirmingBarberId); @endphp
                
                @if($confirmingAction === 'purge' && $targetBarber && $targetBarber->appointments()->exists())
                    <div class="bg-red-50 border-2 border-red-100 p-8 mb-8 text-center">
                        <span class="material-symbols-outlined text-red-600 text-4xl mb-4">warning</span>
                        <h4 class="text-red-700 text-[10px] font-black uppercase tracking-widest mb-2">Integrity Lock Active</h4>
                        <p class="text-[11px] font-bold text-red-600 uppercase leading-relaxed mb-8">
                            This barber has historical booking records. To delete this barber, you must first decouple these records from the history.
                        </p>
                        
                        <div class="flex flex-col gap-3">
                            <button wire:click="forcePurge" class="w-full py-4 bg-red-600 text-white text-[10px] font-black uppercase tracking-widest hover:bg-red-700 transition-all flex items-center justify-center gap-2">
                                <span class="material-symbols-outlined text-sm">link_off</span>
                                <span>Detach History & Purge</span>
                            </button>
                            <button wire:click="cancelAction" class="w-full py-4 bg-zinc-100 text-black text-[10px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all">
                                Cancel and Return
                            </button>
                        </div>
                    </div>
                @else
                    <p class="text-xs text-black/70 leading-relaxed mb-12">
                        @if($confirmingAction === 'resign')
                            Barber will be marked as resigned and removed from the active roster. Historical data will be preserved.
                        @else
                            This will permanently delete the barber record. Only use this to fix input errors.
                        @endif
                    </p>

                    <div class="space-y-6">
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-black/60 block mb-4">
                                Type <span class="text-black font-black uppercase">{{ $confirmingAction }}</span> to confirm
                            </label>
                            <input type="text" wire:model.live="confirmationInput" placeholder="{{ strtoupper($confirmingAction) }}" 
                                   class="w-full border-2 border-zinc-100 bg-zinc-50 p-6 text-2xl font-mono font-black focus:ring-0 transition-all uppercase {{ $confirmingAction === 'resign' ? 'focus:border-orange-500' : 'focus:border-red-600' }}">
                            @error('confirmationInput') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest mt-2 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex gap-4 pt-8">
                            <button wire:click="cancelAction" class="flex-grow py-6 bg-zinc-100 text-black text-[10px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all">
                                Cancel
                            </button>
                            <button wire:click="processAction" 
                                    class="flex-grow py-6 {{ ($confirmingAction === 'resign' && $confirmationInput === 'RESIGN') ? 'bg-orange-500 text-white' : (($confirmingAction === 'purge' && $confirmationInput === 'PURGE') ? 'bg-red-600 text-white' : 'bg-zinc-100 text-zinc-300 cursor-not-allowed') }} text-[10px] font-black uppercase tracking-widest transition-all">
                                Confirm
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
