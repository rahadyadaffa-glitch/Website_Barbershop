<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';

    /**
     * Delete the currently authenticated user.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->validate([
            'password' => ['required', 'string', 'current_password'],
        ]);

        tap(Auth::user(), $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-12">
    <header>
        <h2 class="font-h2 text-2xl uppercase tracking-tight text-red-600">
            {{ __('Terminate Identity') }}
        </h2>

        <p class="mt-2 font-label-caps text-[10px] uppercase tracking-widest text-secondary">
            {{ __('Once your account is deleted, all of its resources and data will be permanently deleted.') }}
        </p>
    </header>

    <button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 text-white px-8 py-4 font-label-caps text-xs uppercase tracking-[0.3em] hover:bg-red-800 transition-all"
    >{{ __('Terminate Account') }}</button>

    <x-modal name="confirm-user-deletion" :show="$errors->isNotEmpty()" focusable>
        <form wire:submit="deleteUser" class="p-12 bg-white border-4 border-red-600">

            <h2 class="font-h2 text-2xl uppercase tracking-tight text-red-600 mb-4">
                {{ __('Critical Confirmation') }}
            </h2>

            <p class="font-body-md text-sm text-black mb-8 leading-relaxed">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
            </p>

            <div class="space-y-2">
                <label for="password" class="font-label-caps text-xs uppercase tracking-widest text-black block">{{ __('Verification Password') }}</label>
                <input
                    wire:model="password"
                    id="password"
                    name="password"
                    type="password"
                    class="w-full border-0 border-b border-black py-4 text-xl font-black focus:border-red-600 focus:ring-0 transition-all"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="mt-12 flex justify-between gap-6">
                <button type="button" x-on:click="$dispatch('close')" class="font-label-caps text-xs uppercase tracking-widest border-b-2 border-black pb-1 hover:opacity-50 transition-opacity">
                    {{ __('Abort') }}
                </button>

                <button type="submit" class="bg-red-600 text-white px-8 py-4 font-label-caps text-xs uppercase tracking-[0.3em] hover:bg-red-800 transition-all">
                    {{ __('Finalize Termination') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
