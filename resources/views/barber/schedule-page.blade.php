<x-app-layout>
    <div class="fixed inset-0 top-20 bg-white z-0">
        <livewire:barber-schedule :barberId="auth()->id()" />
    </div>
</x-app-layout>
