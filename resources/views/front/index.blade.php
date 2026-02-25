<x-layouts.app>
    <x-slot name="title">Platform Pemesanan Tiket Tour & Travel | KreasiTravel</x-slot>

    <!-- Traveloka-Style Hero Section -->
    <div class="relative bg-kreasi-500 pb-32">
        <!-- Subtle Pattern / Gradient -->
        <div class="absolute inset-0 bg-gradient-to-b from-kreasi-600 to-kreasi-500 opacity-90"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-16 text-center lg:text-left lg:flex lg:justify-between lg:items-center">
            <div class="lg:w-1/2">
                <h1 class="text-4xl font-bold tracking-tight text-white sm:text-5xl leading-tight mb-4">
                    Jelajahi Indahnya Dunia <br class="hidden lg:block"> Bersama Kreasi Tour & Travel
                </h1>
                <p class="text-lg text-kreasi-100 max-w-xl mx-auto lg:mx-0">
                    Satu platform untuk semua kebutuhan liburan Anda. Harga transparan, pemesanan mudah, dan pengalaman tak terlupakan.
                </p>
            </div>
            <div class="hidden lg:block lg:w-1/2 relative">
                 <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=2940&auto=format&fit=crop" alt="Bali Beach" class="rounded-2xl shadow-2xl border-4 border-white/20 w-4/5 ml-auto object-cover h-64">
                 <div class="absolute -bottom-6 -left-6 bg-white p-4 rounded-xl shadow-lg flex items-center gap-4">
                     <div class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold">★</div>
                     <div>
                         <p class="font-bold text-gray-900 text-sm">4.9/5 Rating</p>
                         <p class="text-xs text-gray-500">Dari 10k+ Traveler</p>
                     </div>
                 </div>
            </div>
        </div>
    </div>

    <!-- Floating Search Box -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-20 mb-16">
        <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-6 border border-gray-100">
            <div class="flex items-center gap-2 mb-4">
                <div class="px-4 py-2 bg-kreasi-50 text-kreasi-600 font-semibold rounded-lg text-sm flex items-center gap-2 cursor-pointer border border-kreasi-100">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    Paket Tour
                </div>
            </div>
            <form action="{{ route('front.tours') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-grow">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Destinasi atau Nama Tour</label>
                    <div class="relative flex items-center border border-gray-300 rounded-xl overflow-hidden focus-within:border-kreasi-500 focus-within:ring-1 focus-within:ring-kreasi-500 transition-all">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <input type="text" name="q" placeholder="Contoh: Bali, Labuan Bajo, Bromo..." class="w-full pl-10 pr-4 py-3 border-none focus:ring-0 text-gray-900 placeholder-gray-400 text-sm font-medium">
                    </div>
                </div>
                <div class="md:w-64">
                    <label class="block text-xs font-bold text-gray-700 mb-1">Durasi</label>
                    <div class="relative flex items-center border border-gray-300 rounded-xl overflow-hidden focus-within:border-kreasi-500 focus-within:ring-1 focus-within:ring-kreasi-500 transition-all">
                        <svg class="w-5 h-5 text-gray-400 absolute left-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <select name="duration" class="w-full pl-10 pr-4 py-3 border-none focus:ring-0 text-gray-900 bg-white text-sm font-medium">
                            <option value="">Semua Durasi</option>
                            <option value="1">1 Hari Domestik</option>
                            <option value="2">2 - 3 Hari</option>
                            <option value="3">Lebih dari 3 Hari</option>
                        </select>
                    </div>
                </div>
                <div class="md:w-auto flex items-end">
                    <button type="submit" class="w-full md:w-auto bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-xl transition-colors shadow-md flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        Cari Tour
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Promos & Offers (Informational, Traveloka style) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center gap-2">
            Mengapa Memilih Kreasi Tour And Travel?
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-blue-50 text-kreasi-500 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Harga Transparan</h3>
                    <p class="text-sm text-gray-500">Tidak ada biaya admin tersembunyi. Apa yang Anda lihat adalah yang Anda bayar.</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-green-50 text-green-500 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Pembayaran Aman</h3>
                    <p class="text-sm text-gray-500">Sistem keamanan ganda untuk menjamin setiap transaksi kartu kredit maupun transfer.</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-5 rounded-2xl bg-white border border-gray-100 shadow-sm hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-orange-50 text-orange-500 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-1">Dukungan 24/7</h3>
                    <p class="text-sm text-gray-500">Kapanpun Anda butuh bantuan soal perjalanan, kami siap melayani Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Packges Section -->
    <div class="bg-gray-50 py-16 mb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Destinasi Domestik Favorit</h2>
                    <p class="text-gray-500">Nikmati pesona nusantara dengan penawaran tour terbaik.</p>
                </div>
                <a href="{{ route('front.tours') }}" class="text-kreasi-600 font-bold hover:text-kreasi-700 transition-colors hidden sm:block">
                    Lihat Semua
                </a>
            </div>

            @if($tours->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($tours as $tour)
                        <a href="{{ route('front.detail', $tour->slug) }}" class="group block bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100">
                            <div class="relative h-48 overflow-hidden bg-gray-200">
                                @if($tour->thumbnail)
                                    <img src="{{ Storage::url($tour->thumbnail) }}" alt="{{ $tour->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @endif
                                <div class="absolute top-3 right-3 bg-white/95 backdrop-blur-sm px-2 py-1 rounded-lg text-xs font-bold text-gray-900 shadow-sm">
                                    {{ $tour->duration_days }} Hari
                                </div>
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-gray-900 mb-1 group-hover:text-kreasi-600 transition-colors line-clamp-1">
                                    {{ $tour->name }}
                                </h3>
                                <p class="text-xs text-gray-500 flex items-center gap-1 mb-3">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                                    {{ $tour->location }}
                                </p>
                                <div class="pt-3 border-t border-gray-100">
                                    <span class="block text-xs text-gray-400">Mulai dari</span>
                                    <span class="text-orange-500 font-extrabold text-lg">Rp {{ number_format($tour->price_start, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 bg-white rounded-2xl border border-dashed border-gray-300">
                    <p class="text-gray-500">Belum ada tour tersedia.</p>
                </div>
            @endif
        </div>
    </div>

</x-layouts.app>
