<div class="w-full">
    @if (session()->has('message'))
        <div class="p-6 mb-12 text-sm text-green-800 bg-green-50 border border-green-200 uppercase tracking-widest font-bold" role="alert">
            {{ session('message') }}
        </div>
    @endif

    <div class="animate-in fade-in duration-500">
        <!-- Compact Header & Search -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-12 gap-8">
            <h3 class="text-3xl font-display font-black uppercase tracking-tight text-black">Client Management</h3>
            <div class="w-full md:w-96 relative">
                <input wire:model.live="search" type="text" placeholder="SEARCH CLIENTS..." class="w-full border border-zinc-200 bg-zinc-50 px-6 py-3 text-[10px] font-black uppercase tracking-widest focus:ring-0 focus:border-black transition-all">
                <div class="absolute right-4 top-1/2 -translate-y-1/2 text-zinc-300">
                    <span class="material-symbols-outlined text-sm">search</span>
                </div>
            </div>
        </div>

        <!-- High-Density Table View -->
        <div class="pro-card overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-zinc-50 border-b border-zinc-200 text-[10px] font-black uppercase tracking-widest text-zinc-500">
                        <th class="p-5 pl-8">Client Name</th>
                        <th class="p-5">Email Address</th>
                        <th class="p-5">Contact Date</th>
                        <th class="p-5 text-right pr-8">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-xs">
                    @forelse($customers as $customer)
                        <tr class="border-b border-zinc-100 last:border-0 hover:bg-zinc-50 transition-colors group">
                            <td class="p-4 pl-8">
                                <div class="flex items-center gap-4">
                                    <div class="w-8 h-8 bg-zinc-100 border border-zinc-200 flex items-center justify-center rounded-full shrink-0">
                                        <span class="text-[10px] font-black text-black">{{ substr($customer->name, 0, 1) }}</span>
                                    </div>
                                    <span class="font-black text-black uppercase tracking-tight">{{ $customer->name }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="font-mono text-zinc-500">{{ $customer->email }}</span>
                            </td>
                            <td class="p-4">
                                <span class="text-zinc-400 font-bold uppercase tracking-widest text-[9px]">{{ $customer->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="p-4 text-right pr-8">
                                <div class="flex justify-end items-center gap-4">
                                    <a href="{{ route('owner.customer-chronicle', $customer) }}" wire:navigate class="text-[9px] font-black uppercase tracking-widest text-zinc-400 hover:text-black transition-all border border-zinc-200 px-3 py-1.5 hover:border-black">
                                        Chronicle
                                    </a>
                                    <button wire:click="confirmDelete({{ $customer->id }})" class="text-zinc-300 hover:text-red-600 transition-colors">
                                        <span class="material-symbols-outlined text-sm">delete</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-20 text-center text-[10px] font-black uppercase tracking-widest text-zinc-400">
                                No client records found matching your query
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8">
            {{ $customers->links() }}
        </div>
    </div>

    <!-- Safety Delete Modal -->
    @if($confirmingCustomerDeletion)
        <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] flex items-center justify-center p-6 animate-in fade-in duration-300">
            <div class="bg-white w-full max-w-xl p-12 pro-card relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-2 bg-red-600"></div>
                
                <h3 class="text-2xl font-display font-black uppercase tracking-tight text-black mb-4">Identity Purge Protocol</h3>
                <p class="text-xs text-zinc-500 leading-relaxed mb-12">
                    You are about to purge this client's identity and entire history from the digital chronicles. This operation is permanent.
                </p>

                <div class="space-y-6">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-zinc-400 block mb-4">
                            Type <span class="text-black font-black">DELETE</span> below to authorize the purge
                        </label>
                        <input type="text" wire:model.live="deleteConfirmationInput" placeholder="DELETE" 
                               class="w-full border-2 border-zinc-100 bg-zinc-50 p-6 text-2xl font-mono font-black focus:border-red-600 focus:ring-0 transition-all uppercase">
                        @error('deleteConfirmationInput') <span class="text-red-600 text-[10px] uppercase font-bold tracking-widest mt-2 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-4 pt-8">
                        <button wire:click="cancelDelete" class="flex-grow py-6 bg-zinc-100 text-black text-[10px] font-black uppercase tracking-widest hover:bg-zinc-200 transition-all">
                            Abort Mission
                        </button>
                        <button wire:click="deleteCustomer" 
                                class="flex-grow py-6 {{ $deleteConfirmationInput === 'DELETE' ? 'bg-red-600 text-white' : 'bg-zinc-100 text-zinc-300 cursor-not-allowed' }} text-[10px] font-black uppercase tracking-widest transition-all">
                            Finalize Purge
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
