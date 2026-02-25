<x-layouts.app>
    <x-slot name="title">Galeri Perjalanan | Kreasi Tour and Travel</x-slot>

    <!-- Header Section -->
    <div class="bg-black py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 to-black opacity-90"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Galeri Perjalanan</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto">Kumpulan momen bahagia dari para pelanggan Kreasi Tour and Travel.</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @forelse($galleries as $gallery)
                <a href="{{ Storage::url($gallery->media_url) }}" target="_blank" class="block relative rounded-xl overflow-hidden shadow-sm hover:shadow-lg hover:scale-105 transition-all duration-300 group">
                    <img src="{{ Storage::url($gallery->media_url) }}" alt="{{ $gallery->tour->name }}" class="w-full h-48 sm:h-64 object-cover">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <span class="text-white font-bold text-sm text-center px-4">{{ $gallery->tour->name }}</span>
                    </div>
                </a>
            @empty
                <div class="col-span-2 md:col-span-4 text-center py-12 text-gray-500">
                    Belum ada galeri dokumentasi yang tersedia saat ini.
                </div>
            @endforelse
        </div>
        
        <div class="mt-12 flex justify-center">
            {{ $galleries->links() }}
        </div>
        
        <div class="text-center mt-12 mb-8">
            <p class="text-gray-500">Ikuti keseruan lainnya di <a href="#" class="text-kreasi-500 font-bold hover:underline">Instagram Kami</a></p>
        </div>
    </div>
</x-layouts.app>
