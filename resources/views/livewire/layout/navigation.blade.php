<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white text-black font-['Epilogue'] uppercase tracking-widest font-bold text-xs sticky top-0 border-b border-black w-full z-50 transition-all">
    <!-- Primary Navigation Menu -->
    <div class="max-w-[1280px] mx-auto px-8 md:px-16">
        <div class="flex justify-between h-20 items-center">
            <div class="flex items-center gap-12">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate class="text-2xl font-black tracking-tighter text-black uppercase">
                        Clipflow
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-10 sm:flex items-center h-20">
                    <a href="{{ route('dashboard') }}" wire:navigate class="h-full flex items-center transition-all duration-300 {{ request()->routeIs('dashboard') ? 'border-b-2 border-black text-black' : 'text-zinc-400 hover:text-black' }}">
                        {{ __('Dashboard') }}
                    </a>

                    @if(auth()->user()->role === 'owner')
                        <a href="{{ route('owner.barbers') }}" wire:navigate class="h-full flex items-center transition-all duration-300 {{ request()->routeIs('owner.barbers') ? 'border-b-2 border-black text-black' : 'text-zinc-400 hover:text-black' }}">
                            {{ __('Manage Barbers') }}
                        </a>
                        <a href="{{ route('owner.customers') }}" wire:navigate class="h-full flex items-center transition-all duration-300 {{ request()->routeIs('owner.customers') ? 'border-b-2 border-black text-black' : 'text-zinc-400 hover:text-black' }}">
                            {{ __('Manage Users') }}
                        </a>
                    @endif

                    @if(auth()->user()->role === 'barber')
                        <a href="{{ route('schedule') }}" wire:navigate class="h-full flex items-center transition-all duration-300 {{ request()->routeIs('schedule') ? 'border-b-2 border-black text-black' : 'text-zinc-400 hover:text-black' }}">
                            {{ __('Schedule') }}
                        </a>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex items-center gap-6">
                    <span class="font-label-caps text-[10px] uppercase tracking-widest text-black/40">{{ auth()->user()->name }}</span>
                    
                    <a href="{{ route('profile') }}" wire:navigate class="text-black hover:opacity-50 transition-opacity">
                        <span class="material-symbols-outlined text-2xl">account_circle</span>
                    </a>

                    <button wire:click="logout" class="font-label-caps text-[10px] uppercase tracking-widest text-black border border-black px-4 py-2 hover:bg-black hover:text-white transition-all">
                        {{ __('Logout') }}
                    </button>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 text-black hover:opacity-50 transition-all">
                    <span class="material-symbols-outlined text-3xl" x-show="!open">menu</span>
                    <span class="material-symbols-outlined text-3xl" x-show="open">close</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-black bg-white animate-in slide-in-from-top-4 duration-300">
        <div class="pt-4 pb-8 space-y-4 px-8">
            <a href="{{ route('dashboard') }}" wire:navigate class="block py-2 {{ request()->routeIs('dashboard') ? 'text-black font-black' : 'text-zinc-400' }}">
                {{ __('Dashboard') }}
            </a>

            @if(auth()->user()->role === 'owner')
                <a href="{{ route('owner.barbers') }}" wire:navigate class="block py-2 {{ request()->routeIs('owner.barbers') ? 'text-black font-black' : 'text-zinc-400' }}">
                    {{ __('Manage Barbers') }}
                </a>
                <a href="{{ route('owner.customers') }}" wire:navigate class="block py-2 {{ request()->routeIs('owner.customers') ? 'text-black font-black' : 'text-zinc-400' }}">
                    {{ __('Manage Users') }}
                </a>
            @endif

            @if(auth()->user()->role === 'barber')
                <a href="{{ route('schedule') }}" wire:navigate class="block py-2 {{ request()->routeIs('schedule') ? 'text-black font-black' : 'text-zinc-400' }}">
                    {{ __('Schedule') }}
                </a>
            @endif

            <div class="pt-8 mt-8 border-t border-black/10 flex flex-col gap-4">
                <a href="{{ route('profile') }}" wire:navigate class="text-zinc-400 uppercase tracking-widest text-[10px]">Profile</a>
                <button wire:click="logout" class="text-left text-red-600 uppercase tracking-widest text-[10px] font-bold">Logout</button>
            </div>
        </div>
    </div>
</nav>
