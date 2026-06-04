<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Overview') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Welcome Message -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold">Halo, {{ auth()->user()->name }}!</h3>
                    <p class="text-sm text-gray-600 mt-1">Selamat datang di Sistem IT Support. Berikut adalah ringkasan aktivitas tiket Anda hari ini.</p>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <!-- Total -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-indigo-500">
                    <div class="p-6">
                        <p class="text-xs font-bold uppercase text-gray-400 tracking-widest">Total Tiket</p>
                        <p class="text-3xl font-black text-gray-800 mt-2">{{ $stats['total_tickets'] }}</p>
                    </div>
                </div>

                <!-- Open -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-blue-500">
                    <div class="p-6">
                        <p class="text-xs font-bold uppercase text-gray-400 tracking-widest">Open</p>
                        <p class="text-3xl font-black text-blue-600 mt-2">{{ $stats['open_tickets'] }}</p>
                    </div>
                </div>

                <!-- On Progress -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-yellow-500">
                    <div class="p-6">
                        <p class="text-xs font-bold uppercase text-gray-400 tracking-widest">On Progress</p>
                        <p class="text-3xl font-black text-yellow-600 mt-2">{{ $stats['on_progress'] }}</p>
                    </div>
                </div>

                <!-- Resolved/Closed -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-green-500">
                    <div class="p-6">
                        <p class="text-xs font-bold uppercase text-gray-400 tracking-widest">Resolved</p>
                        <p class="text-3xl font-black text-green-600 mt-2">{{ $stats['resolved'] }}</p>
                    </div>
                </div>
            </div>

            <!-- Recent Activity Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="font-bold text-gray-800">Tiket Terbaru</h3>
                        <a href="{{ auth()->user()->isItSupport() ? route('admin.tickets.index') : route('tickets.index') }}" class="text-xs text-indigo-600 font-bold hover:underline uppercase tracking-widest">Lihat Semua</a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-100">
                            <thead>
                                <tr class="text-left text-[10px] uppercase tracking-widest text-gray-400">
                                    <th class="pb-3">No</th>
                                    <th class="pb-3">{{ auth()->user()->isItSupport() ? 'Karyawan' : 'Kategori' }}</th>
                                    <th class="pb-3">Subjek</th>
                                    <th class="pb-3">Status</th>
                                    <th class="pb-3 text-right">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($recent_tickets as $ticket)
                                    <tr class="text-sm">
                                        <td class="py-4 font-bold text-gray-900">{{ $ticket->ticket_no }}</td>
                                        <td class="py-4 text-gray-600">{{ auth()->user()->isItSupport() ? $ticket->user->name : $ticket->category->name }}</td>
                                        <td class="py-4 text-gray-600">{{ Str::limit($ticket->title, 40) }}</td>
                                        <td class="py-4">
                                            @php
                                                $statusClasses = [
                                                    'open' => 'bg-blue-50 text-blue-600',
                                                    'on_progress' => 'bg-yellow-50 text-yellow-600',
                                                    'resolved' => 'bg-green-50 text-green-600',
                                                    'closed' => 'bg-gray-50 text-gray-600',
                                                ];
                                            @endphp
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $statusClasses[$ticket->status] ?? '' }}">
                                                {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                            </span>
                                        </td>
                                        <td class="py-4 text-right text-xs text-gray-400">{{ $ticket->created_at->format('d/m/Y') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-10 text-center text-gray-400 text-xs italic">Belum ada aktivitas tiket terbaru.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
