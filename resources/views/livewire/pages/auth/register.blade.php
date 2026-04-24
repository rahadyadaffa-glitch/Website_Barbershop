<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        event(new Registered($user = User::create($validated)));

        Auth::login($user);

        $this->redirect(route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="w-full max-w-[540px] bg-white border border-black p-8 md:p-12 z-10 shadow-[20px_20px_0px_0px_rgba(0,0,0,0.05)]">
    <div class="mb-stack-lg text-center md:text-left">
        <h1 class="font-black text-5xl md:text-6xl text-black uppercase tracking-tighter mb-unit leading-none">Join Clipflow.</h1>
        <p class="font-body-md text-body-md text-secondary mt-4">Create an account to start your precision journey.</p>
    </div>

    <form wire:submit="register" class="space-y-stack-md">
        <!-- Name -->
        <div class="space-y-unit">
            <label for="name" class="font-label-caps text-label-caps uppercase text-black block">Full Name</label>
            <input wire:model="name" id="name" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-black font-body-md placeholder:text-secondary-fixed-dim focus:border-black focus:ring-0 transition-all duration-300" 
                placeholder="John Doe" required type="text" name="name" autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="space-y-unit">
            <label for="email" class="font-label-caps text-label-caps uppercase text-black block">Email</label>
            <input wire:model="email" id="email" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-black font-body-md placeholder:text-secondary-fixed-dim focus:border-black focus:ring-0 transition-all duration-300" 
                placeholder="j.doe@clipflow.com" required type="email" name="email" autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-stack-md">
            <!-- Password -->
            <div class="space-y-unit">
                <label for="password" class="font-label-caps text-label-caps uppercase text-black block">Password</label>
                <input wire:model="password" id="password" 
                    class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-black font-body-md placeholder:text-secondary-fixed-dim focus:border-black focus:ring-0 transition-all duration-300" 
                    placeholder="••••••••" required type="password" name="password" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Confirm Password -->
            <div class="space-y-unit">
                <label for="password_confirmation" class="font-label-caps text-label-caps uppercase text-black block">Confirm</label>
                <input wire:model="password_confirmation" id="password_confirmation" 
                    class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-black font-body-md placeholder:text-secondary-fixed-dim focus:border-black focus:ring-0 transition-all duration-300" 
                    placeholder="••••••••" required type="password" name="password_confirmation" autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <!-- Register Button -->
        <button class="w-full bg-black text-white py-6 mt-8 font-label-caps text-label-caps uppercase tracking-[0.2em] hover:bg-white hover:text-black border border-black transition-all duration-300 active:scale-[0.98]" type="submit">
            Create Account
        </button>
    </form>

    <div class="mt-stack-lg pt-stack-md border-t border-black/10 text-center">
        <p class="font-body-md text-secondary">
            Already have an account? 
            <a wire:navigate class="text-black font-bold underline underline-offset-4 decoration-2 hover:opacity-70 transition-opacity" href="{{ route('login') }}">Login</a>
        </p>
    </div>
</div>
