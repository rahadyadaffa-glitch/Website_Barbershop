<x-app-layout>
    <x-slot name="header">
        {{ __('Identity') }}
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div class="space-y-12">
            <div class="pro-card p-8 md:p-12">
                <livewire:profile.update-profile-information-form />
            </div>

            <div class="pro-card p-8 md:p-12">
                <livewire:profile.update-password-form />
            </div>
        </div>

        <div class="space-y-12">
            <div class="pro-card p-8 md:p-12 border-red-100">
                <livewire:profile.delete-user-form />
            </div>
        </div>
    </div>
</x-app-layout>
