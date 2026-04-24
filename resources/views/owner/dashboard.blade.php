<x-app-layout>
    <x-slot name="header">
        Dashboard Overview
    </x-slot>

    @php
        $totalRevenue = \App\Models\Appointment::where('status', 'paid')->sum('total_price');
        $totalBookings = \App\Models\Appointment::where('status', 'paid')->count();
        $recentTransactions = \App\Models\Appointment::with(['service', 'barber'])
            ->where('status', 'paid')
            ->orderBy('start_time', 'desc')
            ->take(5)
            ->get();
    @endphp

    <!-- Metrics Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="pro-card p-8 group hover:border-black transition-all">
            <div class="flex justify-between items-start mb-6">
                <p class="text-[10px] font-black uppercase tracking-widest text-black">Total Revenue</p>
                <div class="p-2 bg-zinc-50 border border-zinc-100 text-zinc-400 group-hover:text-black transition-colors">
                    <span class="material-symbols-outlined text-sm">payments</span>
                </div>
            </div>
            <p class="text-4xl font-display font-black text-black mb-1">
                Rp {{ number_format($totalRevenue, 0, ',', '.') }}
            </p>
        </div>

        <div class="pro-card p-8 group hover:border-black transition-all">
            <div class="flex justify-between items-start mb-6">
                <p class="text-[10px] font-black uppercase tracking-widest text-black">Total Bookings</p>
                <div class="p-2 bg-zinc-50 border border-zinc-100 text-zinc-400 group-hover:text-black transition-colors">
                    <span class="material-symbols-outlined text-sm">calendar_month</span>
                </div>
            </div>
            <p class="text-4xl font-display font-black text-black mb-1">
                {{ number_format($totalBookings) }}
            </p>
        </div>

        <div class="pro-card p-8 group hover:border-black transition-all">
            <div class="flex justify-between items-start mb-6">
                <p class="text-[10px] font-black uppercase tracking-widest text-black">Average Ticket</p>
                <div class="p-2 bg-zinc-50 border border-zinc-100 text-zinc-400 group-hover:text-black transition-colors">
                    <span class="material-symbols-outlined text-sm">analytics</span>
                </div>
            </div>
            <p class="text-4xl font-display font-black text-black mb-1">
                Rp {{ number_format($totalBookings > 0 ? $totalRevenue / $totalBookings : 0, 0, ',', '.') }}
            </p>
            <div class="flex items-center gap-2 text-[10px] font-bold text-black/60 uppercase tracking-tight">
                <span>Operational Benchmark</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Activity -->
        <div class="lg:col-span-2">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xs font-black uppercase tracking-[0.3em] text-black">Recent Transactions</h3>
                <a href="#" class="text-[10px] font-bold text-black/60 hover:text-black uppercase tracking-widest transition-colors">View All Analysis</a>
            </div>
            <div class="pro-card overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-zinc-50 border-b border-zinc-200 text-[10px] font-black uppercase tracking-widest text-black/80">
                            <th class="p-4 pl-6">Client</th>
                            <th class="p-4">Barber</th>
                            <th class="p-4">Service</th>
                            <th class="p-4 text-right pr-6">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs">
                        @foreach($recentTransactions as $tx)
                            <tr class="border-b border-zinc-100 last:border-0 hover:bg-zinc-50 transition-colors">
                                <td class="p-4 pl-6">
                                    <p class="font-bold text-black uppercase tracking-tight">{{ $tx->customer_name }}</p>
                                    <p class="text-[10px] text-black/60">{{ $tx->start_time->format('d M Y, H:i') }}</p>
                                </td>
                                <td class="p-4">
                                    <span class="px-2 py-1 bg-zinc-100 text-black font-black text-[9px] uppercase tracking-widest border border-zinc-200">{{ $tx->barber->name }}</span>
                                </td>
                                <td class="p-4 text-black/80 uppercase tracking-tighter">{{ $tx->service->name }}</td>
                                <td class="p-4 text-right pr-6 font-mono font-bold text-black">Rp{{ number_format($tx->total_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
