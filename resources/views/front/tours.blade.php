<x-layouts.app>
    <x-slot name="title">Daftar Paket Tour | Kreasi Tour and Travel</x-slot>

    <!-- Header Section -->
    <div class="bg-kreasi-500 py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-kreasi-600 to-kreasi-500 opacity-90"></div>
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Temukan Petualanganmu</h1>
            <p class="text-lg text-kreasi-100 max-w-2xl mx-auto">Tersedia berbagai pilihan destinasi terbaik untuk memenuhi dahaga traveling Anda.</p>
        </div>
    </div>

    <!-- Search Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
        <div class="bg-white p-6 rounded-2xl shadow-xl shadow-gray-200/50 border border-gray-100">
            <form action="{{ route('front.tours') }}" method="GET" class="flex flex-col md:flex-row gap-4">
                <div class="flex-grow relative flex items-center border border-gray-300 rounded-xl overflow-hidden focus-within:border-kreasi-500 focus-within:ring-1 focus-within:ring-kreasi-500 transition-all">
                    <svg class="w-5 h-5 text-gray-400 absolute left-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" name="q" placeholder="Cari nama pantai, gunung, kota..." value="{{ request('q') }}" class="w-full pl-12 pr-4 py-3 border-none focus:ring-0 text-gray-900 placeholder-gray-400 font-medium">
                </div>
                <!-- Filters -->
                <div class="md:w-64 border border-gray-300 rounded-xl overflow-hidden focus-within:border-kreasi-500 focus-within:ring-1 focus-within:ring-kreasi-500 transition-all bg-white">
                    <select name="destination" class="w-full py-3 px-4 border-none focus:ring-0 text-gray-700 font-medium">
                        <option value="">Semua Destinasi</option>
                        @foreach($allDestinations as $dest)
                            <option value="{{ $dest->id }}" {{ request('destination') == $dest->id ? 'selected' : '' }}>{{ $dest->name }} ({{ $dest->tours_count }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white font-bold py-3 px-8 rounded-xl transition-colors shadow-md flex-shrink-0 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    Cari
                </button>
            </form>
        </div>
    </div>

    <!-- Tour List -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 mb-20 bg-gray-50">
        
        <div class="mb-8 flex justify-between items-center border-b border-gray-200 pb-4">
            <h2 class="text-2xl font-bold text-gray-900">
                @if(request('q'))
                    Hasil Pencaian untuk "{{ request('q') }}" <span class="text-gray-500 font-normal text-lg">({{ $tours->total() }} Ditemukan)</span>
                @else
                    Semua Paket Tour <span class="text-gray-500 font-normal text-lg">({{ $tours->total() }} Paket)</span>
                @endif
            </h2>
        </div>

        @if($tours->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach ($tours as $tour)
                    <a href="{{ route('front.detail', $tour->slug) }}" class="group block bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-300 ring-1 ring-gray-100 hover:ring-kreasi-200 transform hover:-translate-y-1">
                        <div class="relative h-60 overflow-hidden">
                            @if($tour->thumbnail)
                                <img src="{{ Storage::url($tour->thumbnail) }}" alt="{{ $tour->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @else
                                <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=2073&auto=format&fit=crop" alt="Placeholder" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                            <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-sm font-bold text-gray-900 shadow-sm">
                                {{ $tour->duration_days }} Hari
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-1.5 text-sm text-kreasi-600 font-medium bg-kreasi-50 px-2.5 py-1 rounded-md">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>{{ $tour->destination->name ?? $tour->location ?? 'Indonesia' }}</span>
                                </div>
                                <span class="bg-blue-50 text-blue-700 text-xs font-bold px-2.5 py-1 rounded border border-blue-200">Terbuka</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-kreasi-600 transition-colors line-clamp-2">
                                {{ $tour->name }}
                            </h3>
                            <!-- Excerpt Description -->
                            <div class="text-sm text-gray-500 line-clamp-2 mb-6">
                                {!! strip_tags($tour->description) !!}
                            </div>
                            
                            <div class="flex items-end justify-between mt-auto">
                                <div>
                                    <span class="block text-xs text-gray-500 mb-0.5">Mulai dari</span>
                                    <span class="text-xl font-black text-gray-900">Rp {{ number_format($tour->price_start, 0, ',', '.') }}</span>
                                </div>
                                <span class="inline-flex w-10 h-10 bg-kreasi-50 rounded-xl items-center justify-center text-kreasi-600 group-hover:bg-kreasi-500 group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination logic here -->
            <div class="mt-12 flex justify-center">
                {{ $tours->links() }}
            </div>
            
        @else
            <div class="text-center py-20 bg-white rounded-3xl border border-dashed border-gray-300">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                </svg>
                <h3 class="mt-2 text-md font-bold text-gray-900">Pencarian Tidak Ditemukan</h3>
                <p class="mt-1 text-sm text-gray-500">Coba ubah kata kunci atau hapus filter untuk melihat paket lainnya.</p>
                @if(request('q'))
                    <a href="{{ route('front.tours') }}" class="mt-6 inline-block bg-kreasi-100 text-kreasi-700 font-semibold py-2 px-6 rounded-lg transition-colors hover:bg-kreasi-200">
                        Hapus Filter Pencarian
                    </a>
                @endif
            </div>
        @endif
    </div>

</x-layouts.app>
