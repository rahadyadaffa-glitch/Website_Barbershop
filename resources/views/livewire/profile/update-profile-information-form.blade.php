<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    /**
     * Mount the component.
     */
    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    /**
     * Update the profile information for the currently authenticated user.
     */
    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ]);

        $user->fill($validated);

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    /**
     * Send an email verification notification to the current user.
     */
    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));

            return;
        }

        $user->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section>
    <header>
        <h2 class="font-h2 text-2xl uppercase tracking-tight text-black">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-2 font-label-caps text-[10px] uppercase tracking-widest text-secondary">
            {{ __("Update your account's profile information and email address.") }}
        </p>
    </header>

    <form wire:submit="updateProfileInformation" class="mt-12 space-y-8">
        <div class="space-y-2">
            <label for="name" class="font-label-caps text-xs uppercase tracking-widest text-black">{{ __('Name') }}</label>
            <input wire:model="name" id="name" name="name" type="text" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-xl font-black uppercase focus:border-black focus:ring-0 transition-all" 
                required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="space-y-2">
            <label for="email" class="font-label-caps text-xs uppercase tracking-widest text-black">{{ __('Email') }}</label>
            <input wire:model="email" id="email" name="email" type="email" 
                class="w-full border-0 border-b border-black/20 bg-transparent py-4 text-xl font-black focus:border-black focus:ring-0 transition-all" 
                required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-4 text-black">
                        {{ __('Your email address is unverified.') }}

                        <button wire:click.prevent="sendVerification" class="underline font-bold uppercase tracking-widest text-[10px] hover:opacity-50 transition-opacity">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-bold text-[10px] uppercase tracking-widest text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="bg-black text-white px-12 py-6 font-label-caps text-xs uppercase tracking-[0.3em] hover:bg-zinc-800 transition-all">
                {{ __('Save') }}
            </button>

            <x-action-message class="font-bold text-[10px] uppercase tracking-widest text-zinc-400" on="profile-updated">
                {{ __('Update Secured.') }}
            </x-action-message>
        </div>
    </form>
</section>
