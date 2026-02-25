<x-layouts.app>
    <x-slot name="title">Destinasi Wisata | Kreasi Tour and Travel</x-slot>

    <!-- Header Section -->
    <div class="bg-black py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 to-black opacity-90"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Destinasi Wisata</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto">Temukan destinasi impian Anda. Pilih tujuan dan jelajahi paket tour yang tersedia.</p>
        </div>
    </div>

    <!-- Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($destinations as $destination)
                <a href="{{ route('front.tours', ['destination' => $destination->id]) }}" class="group relative rounded-3xl overflow-hidden shadow-lg block aspect-[4/3]">
                    @if($destination->image)
                        <img src="{{ Storage::url($destination->image) }}" alt="{{ $destination->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-kreasi-500 to-kreasi-700 flex items-center justify-center">
                            <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6">
                        @if($destination->province)
                        <span class="bg-kreasi-500 text-white text-xs font-bold px-2 py-1 rounded-md mb-2 inline-block">{{ $destination->province }}</span>
                        @endif
                        <h3 class="text-xl font-bold text-white mb-1">{{ $destination->name }}</h3>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-300 text-sm">{{ $destination->tours_count }} Paket Tour</span>
                            <span class="font-bold text-kreasi-400 opacity-0 group-hover:opacity-100 transition-opacity">Lihat Paket &rarr;</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-12 text-gray-500">
                    Belum ada destinasi yang tersedia saat ini.
                </div>
            @endforelse
        </div>
        
        <div class="mt-12 flex justify-center">
            {{ $destinations->links() }}
        </div>
    </div>
</x-layouts.app>
