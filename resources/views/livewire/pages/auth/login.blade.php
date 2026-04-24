<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $user = auth()->user();
        
        if ($user->role === 'owner' || $user->role === 'barber') {
            $this->redirect(route('dashboard', absolute: false), navigate: true);
        } else {
            $this->redirectIntended(default: route('book', absolute: false), navigate: true);
        }
    }
}; ?>

<div class="w-full max-w-[480px] bg-white border border-black p-8 md:p-12 z-10 shadow-[20px_20px_0px_0px_rgba(0,0,0,0.05)]">
    <div class="mb-stack-lg text-center md:text-left">
        <h1 class="font-black text-5xl md:text-6xl text-black uppercase tracking-tighter mb-unit leading-none">Welcome back.</h1>
        <p class="font-body-md text-body-md text-secondary mt-4">Enter your credentials to access the precision workspace.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form wire:submit="login" class="space-y-stack-md">
        <!-- Email Input -->
        <div class="space-y-unit">
            <label for="email" class="font-label-caps text-label-caps uppercase text-black block">Email</label>
            <input wire:model="form.email" id="email" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-black font-body-md placeholder:text-secondary-fixed-dim focus:border-black focus:ring-0 transition-all duration-300" 
                placeholder="j.doe@clipflow.com" required type="email" name="email" autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
        </div>

        <!-- Password Input -->
        <div class="space-y-unit">
            <div class="flex justify-between items-center">
                <label for="password" class="font-label-caps text-label-caps uppercase text-black">Password</label>
                @if (Route::has('password.request'))
                    <a wire:navigate class="text-sm font-bold uppercase tracking-[0.2em] text-black hover:opacity-50 underline underline-offset-8" href="{{ route('password.request') }}">Forgot?</a>
                @endif
            </div>
            <input wire:model="form.password" id="password" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-black font-body-md placeholder:text-secondary-fixed-dim focus:border-black focus:ring-0 transition-all duration-300" 
                placeholder="••••••••" required type="password" name="password" autocomplete="current-password" />
            <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember" class="inline-flex items-center cursor-pointer group">
                <input wire:model="form.remember" id="remember" type="checkbox" class="rounded-none border-black/20 text-black shadow-sm focus:ring-black" name="remember">
                <span class="ms-2 text-xs font-label-caps uppercase text-black group-hover:opacity-50 transition-colors">{{ __('Remember me') }}</span>
            </label>
        </div>

        <!-- Login Button -->
        <button class="w-full bg-black text-white py-6 mt-8 font-label-caps text-label-caps uppercase tracking-[0.2em] hover:bg-white hover:text-black border border-black transition-all duration-300 active:scale-[0.98]" type="submit">
            Login
        </button>
    </form>

    <div class="mt-stack-lg pt-stack-md border-t border-black/10 text-center">
        <p class="font-body-md text-secondary">
            Don't have an account? 
            <a wire:navigate class="text-black font-bold underline underline-offset-4 decoration-2 hover:opacity-70 transition-opacity" href="{{ route('register') }}">Register</a>
        </p>
    </div>
</div>
