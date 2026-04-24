<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $current_password = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Update the password for the currently authenticated user.
     */
    public function updatePassword(): void
    {
        try {
            $validated = $this->validate([
                'current_password' => ['required', 'string', 'current_password'],
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->reset('current_password', 'password', 'password_confirmation');

            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('current_password', 'password', 'password_confirmation');

        $this->dispatch('password-updated');
    }
}; ?>

<section>
    <header>
        <h2 class="font-h2 text-2xl uppercase tracking-tight text-black">
            {{ __('Security Protocols') }}
        </h2>

        <p class="mt-2 font-label-caps text-[10px] uppercase tracking-widest text-secondary">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form wire:submit="updatePassword" class="mt-12 space-y-8">
        <div class="space-y-2">
            <label for="update_password_current_password" class="font-label-caps text-xs uppercase tracking-widest text-black">{{ __('Current Password') }}</label>
            <input wire:model="current_password" id="update_password_current_password" name="current_password" type="password" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-xl font-black focus:border-black focus:ring-0 transition-all" 
                autocomplete="current-password" />
            <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label for="update_password_password" class="font-label-caps text-xs uppercase tracking-widest text-black">{{ __('New Password') }}</label>
            <input wire:model="password" id="update_password_password" name="password" type="password" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-xl font-black focus:border-black focus:ring-0 transition-all" 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="space-y-2">
            <label for="update_password_password_confirmation" class="font-label-caps text-xs uppercase tracking-widest text-black">{{ __('Confirm Password') }}</label>
            <input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-xl font-black focus:border-black focus:ring-0 transition-all" 
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="bg-black text-white px-12 py-6 font-label-caps text-xs uppercase tracking-[0.3em] hover:bg-zinc-800 transition-all">
                {{ __('Update Sequence') }}
            </button>

            <x-action-message class="font-bold text-[10px] uppercase tracking-widest text-zinc-400" on="password-updated">
                {{ __('Protocol Updated.') }}
            </x-action-message>
        </div>
    </form>
</section>
