<x-layouts.app>
    <x-slot name="title">Dashboard | Kreasi Tour and Travel</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col md:flex-row gap-8">
            
            <!-- Sidebar -->
            <div class="md:w-64 shrink-0">
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="w-12 h-12 bg-kreasi-100 text-kreasi-600 rounded-full flex items-center justify-center font-bold text-xl uppercase">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900">{{ auth()->user()->name }}</h3>
                            <p class="text-sm text-gray-500">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    
                    <nav class="space-y-2">
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-kreasi-50 text-kreasi-600 rounded-xl font-medium transition-colors">
                            <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            Pesanan Saya
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-xl font-medium transition-colors">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                            Pengaturan Profil
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 rounded-xl font-medium transition-colors">
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Keluar
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Content Area -->
            <div class="flex-1">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Riwayat Pesanan</h2>

                @if($bookings->count() > 0)
                    <div class="space-y-6">
                        @foreach($bookings as $booking)
                            <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-100 pb-4 mb-4">
                                    <div>
                                        <p class="text-sm text-gray-500 mb-1">Invoice: <span class="font-bold text-gray-900">{{ $booking->invoice_no }}</span></p>
                                        <p class="text-xs text-gray-400">{{ $booking->created_at->format('d M Y, H:i') }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                        @if($booking->payment_status === 'paid') bg-green-100 text-green-700
                                        @elseif($booking->payment_status === 'cancelled') bg-red-100 text-red-700
                                        @else bg-yellow-100 text-yellow-700 @endif">
                                        {{ $booking->payment_status }}
                                    </span>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-6">
                                    <div class="w-24 h-24 rounded-2xl overflow-hidden bg-gray-100 shrink-0 hidden sm:block">
                                        @if($booking->schedule->tour->thumbnail)
                                            <img src="{{ Storage::url($booking->schedule->tour->thumbnail) }}" class="w-full h-full object-cover">
                                        @endif
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $booking->schedule->tour->name }}</h3>
                                        <p class="text-sm text-gray-500 mb-3">
                                            {{ \Carbon\Carbon::parse($booking->schedule->departure_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($booking->schedule->return_date)->format('d M Y') }}
                                        </p>
                                        <p class="font-black text-gray-900">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="shrink-0 flex items-center justify-end">
                                        <a href="{{ route('dashboard.booking.show', $booking->invoice_no) }}" class="inline-flex items-center justify-center px-6 py-3 border border-gray-200 shadow-sm text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none transition-colors">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-8">
                        {{ $bookings->links() }}
                    </div>
                @else
                    <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                        <h3 class="mt-2 text-md font-bold text-gray-900">Belum Ada Pesanan</h3>
                        <p class="mt-1 text-sm text-gray-500">Anda belum membuat pemesanan tour apa pun.</p>
                        <a href="{{ route('front.tours') }}" class="mt-6 inline-block bg-kreasi-500 text-white font-bold py-3 px-8 rounded-xl transition-colors hover:bg-kreasi-600 shadow-sm">
                            Cari Paket Tour Sekarang
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
