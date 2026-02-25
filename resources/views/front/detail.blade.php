<x-layouts.app>
    <x-slot name="title">{{ $tour->name }} | Kreasi Tour and Travel</x-slot>

    <!-- Header / Hero Product Image -->
    <div class="relative h-[60vh] md:h-[70vh] w-full bg-gray-900">
        @if($tour->thumbnail)
            <img src="{{ Storage::url($tour->thumbnail) }}" alt="{{ $tour->name }}" class="w-full h-full object-cover">
        @else
            <img src="https://images.unsplash.com/photo-1544644181-1484b3fdfc62?q=80&w=2940&auto=format&fit=crop" alt="Tour" class="w-full h-full object-cover">
        @endif
        <div class="absolute inset-0 bg-gradient-to-t from-gray-900 via-gray-900/40 to-transparent"></div>
        
        <div class="absolute bottom-0 left-0 w-full">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
                <div class="flex items-center gap-3 mb-4">
                    <span class="bg-kreasi-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                        {{ $tour->duration_days }} Hari
                    </span>
                    <span class="flex items-center gap-1.5 text-sm text-gray-200 font-medium bg-gray-900/60 backdrop-blur-sm px-3 py-1 rounded-full border border-gray-700">
                        <svg class="w-4 h-4 text-kreasi-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $tour->location }}
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white mb-4 leading-tight">
                    {{ $tour->name }}
                </h1>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- Left Column: Details -->
            <div class="lg:w-2/3">
                <!-- Tabs Navigation Setup (Alpine) -->
                <div x-data="{ tab: 'deskripsi' }">
                    <div class="border-b border-gray-200 mb-8 sticky top-20 bg-gray-50 z-20 pt-4">
                        <nav class="-mb-px flex space-x-8 overflow-x-auto [&::-webkit-scrollbar]:hidden [-ms-overflow-style:none] [scrollbar-width:none]" aria-label="Tabs">
                            <button @click="tab = 'deskripsi'" :class="{'border-kreasi-500 text-kreasi-600': tab === 'deskripsi', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'deskripsi'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-base md:text-lg transition-colors">
                                Informasi Tour
                            </button>
                            <button @click="tab = 'itinerary'" :class="{'border-kreasi-500 text-kreasi-600': tab === 'itinerary', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'itinerary'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-base md:text-lg transition-colors">
                                Jadwal Perjalanan
                            </button>
                            <button @click="tab = 'galeri'" :class="{'border-kreasi-500 text-kreasi-600': tab === 'galeri', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'galeri'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-base md:text-lg transition-colors">
                                Galeri Tour
                            </button>
                            <button @click="tab = 'peta'" :class="{'border-kreasi-500 text-kreasi-600': tab === 'peta', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': tab !== 'peta'}" class="whitespace-nowrap py-4 px-1 border-b-2 font-bold text-base md:text-lg transition-colors">
                                Peta Rute
                            </button>
                        </nav>
                    </div>

                    <!-- Tab Content: Deskripsi -->
                    <div x-show="tab === 'deskripsi'" x-transition.opacity.duration.300ms>
                        <div class="prose md:prose-lg prose-orange max-w-none text-gray-600 leading-relaxed">
                            {!! $tour->description !!}
                        </div>
                    </div>

                    <!-- Tab Content: Itinerary -->
                    <div x-show="tab === 'itinerary'" style="display: none;" x-transition.opacity.duration.300ms>
                        @if($tour->itineraries->count() > 0)
                            <div class="space-y-8">
                                @foreach($tour->itineraries as $itinerary)
                                    <div class="relative bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex gap-6 group hover:border-kreasi-200 hover:shadow-md transition-all">
                                        
                                        <div class="flex-shrink-0 flex flex-col items-center">
                                            <div class="w-14 h-14 bg-kreasi-50 rounded-2xl flex items-center justify-center font-black text-xl text-kreasi-600 border border-kreasi-100 mb-2">
                                                D{{ $itinerary->day_number }}
                                            </div>
                                            @if(!$loop->last)
                                                <div class="w-0.5 h-full bg-kreasi-100 group-hover:bg-kreasi-200 transition-colors mt-2"></div>
                                            @endif
                                        </div>

                                        <div class="pb-6">
                                            <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $itinerary->title }}</h3>
                                            <div class="prose prose-gray text-gray-600">
                                                {!! $itinerary->description !!}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic p-8 bg-white border border-gray-100 rounded-2xl text-center">Detail jadwal perjalanan belum tersedia.</p>
                        @endif
                    </div>

                    <!-- Tab Content: Galeri -->
                    <div x-show="tab === 'galeri'" style="display: none;" x-transition.opacity.duration.300ms>
                        @if($tour->documentations->count() > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                @foreach($tour->documentations as $doc)
                                    <a href="#" class="block rounded-2xl overflow-hidden aspect-square hover:opacity-90 transition-opacity ring-1 ring-gray-200">
                                        <img src="{{ Storage::url($doc->media_url) }}" alt="{{ $doc->description }}" class="w-full h-full object-cover">
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic p-8 bg-white border border-gray-100 rounded-2xl text-center">Belum ada foto galeri.</p>
                        @endif
                    </div>

                    <!-- Tab Content: Peta -->
                    <div x-show="tab === 'peta'" style="display: none;" x-transition.opacity.duration.300ms>
                        @if($tour->mapsLocations->count() > 0)
                            <div class="space-y-6">
                                @foreach($tour->mapsLocations as $map)
                                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-gray-100 ring-1 ring-gray-50">
                                        <h3 class="text-xl font-bold text-gray-900 mb-2 flex items-center gap-2">
                                            <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            {{ $map->name }}
                                        </h3>
                                        @if($map->description)
                                            <p class="text-gray-600 mb-4">{{ $map->description }}</p>
                                        @endif
                                        <div class="aspect-video w-full rounded-2xl overflow-hidden border border-gray-200 bg-gray-100">
                                            <!-- Assuming the iframe URL is stored directly or we create iframe from link -->
                                            @if(str_contains($map->iframe_code ?? '', '<iframe'))
                                                {!! $map->iframe_code !!}
                                            @elseif($map->url_link)
                                                <a href="{{ $map->url_link }}" target="_blank" class="w-full h-full flex flex-col items-center justify-center text-gray-500 hover:text-kreasi-600 transition-colors bg-gray-50 hover:bg-kreasi-50 group">
                                                    <svg class="w-12 h-12 mb-2 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                                                    <span class="font-semibold">Buka Peta di Google Maps</span>
                                                </a>
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-gray-400">Peta tidak tersedia</div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 italic p-8 bg-white border border-gray-100 rounded-2xl text-center">Data lokasi peta belum tersedia.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Booking Widget -->
            <div class="lg:w-1/3">
                <div class="bg-white rounded-3xl p-8 shadow-xl shadow-gray-200/50 border border-gray-100 sticky top-28">
                    <p class="text-sm text-gray-500 font-semibold uppercase tracking-wider mb-2">Mulai Dari</p>
                    <div class="flex items-baseline gap-2 mb-8">
                        <span class="text-3xl lg:text-4xl font-black text-gray-900">Rp {{ number_format($tour->price_start, 0, ',', '.') }}</span>
                        <span class="text-gray-500 font-medium">/ pax</span>
                    </div>

                    <h3 class="font-bold text-lg text-gray-900 mb-4 border-b border-gray-100 pb-2">Pilih Tanggal Jadwal</h3>
                    
                    @if($tour->schedules->count() > 0)
                        <form id="booking-form" action="" method="GET" class="space-y-5" onsubmit="event.preventDefault(); const id = document.querySelector('input[name=\'schedule_id\']:checked').value; window.location.href='/checkout/'+id;">
                            <div class="space-y-3 max-h-64 overflow-y-auto pr-2 custom-scrollbar">
                                @foreach($tour->schedules as $schedule)
                                    <label class="relative flex cursor-pointer rounded-2xl border bg-white p-4 shadow-sm focus:outline-none transition-all has-[:checked]:border-kreasi-500 has-[:checked]:ring-1 has-[:checked]:ring-kreasi-500 has-[:checked]:bg-kreasi-50 border-gray-200 hover:border-kreasi-300">
                                        <input type="radio" name="schedule_id" value="{{ $schedule->id }}" class="peer sr-only" required>
                                        <div class="flex flex-1">
                                            <div class="flex flex-col">
                                                <span class="block text-sm font-semibold text-gray-900">
                                                    {{ \Carbon\Carbon::parse($schedule->departure_date)->format('d M Y') }} - {{ \Carbon\Carbon::parse($schedule->return_date)->format('d M Y') }}
                                                </span>
                                                <span class="mt-1 flex items-center text-xs text-gray-500 gap-1.5 font-medium">
                                                    <span class="w-2 h-2 rounded-full @if($schedule->available_seat > 10) bg-green-500 @else bg-orange-500 @endif"></span>
                                                    Tersisa {{ $schedule->available_seat }} kursi (Kuota: {{ $schedule->quota }})
                                                </span>
                                            </div>
                                        </div>
                                        <svg class="h-6 w-6 text-kreasi-600 peer-checked:block opacity-0 peer-checked:opacity-100 transition-opacity" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                    </label>
                                @endforeach
                            </div>

                            <button type="submit" class="w-full bg-kreasi-500 hover:bg-kreasi-600 text-white font-bold py-4 rounded-xl text-lg shadow-lg shadow-kreasi-500/30 transition-all transform hover:-translate-y-0.5 mt-6">
                                Pesan Perjalanan Ini
                            </button>
                            <p class="text-center text-xs text-gray-400 mt-4">Tanpa biaya tambahan tersembunyi. Pembayaran aman.</p>
                        </form>
                    @else
                        <div class="bg-gray-50 rounded-2xl p-6 text-center border border-gray-100">
                            <svg class="mx-auto h-8 w-8 text-gray-400 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-gray-600 font-medium">Jadwal Belum Tersedia</p>
                            <p class="text-xs text-gray-400 mt-1">Silakan hubungi kami untuk informasi open trip selanjutnya.</p>
                        </div>
                        <a href="https://wa.me/6281234567890?text=Halo%20Kreasi%20Tour%2C%20saya%20ingin%20bertanya%20tentang%20paket%20tour%20{{ urlencode($tour->name) }}" target="_blank" class="w-full bg-green-600 border border-transparent text-white font-bold py-4 rounded-xl text-lg hover:bg-green-700 transition-colors mt-6 text-center block flex items-center justify-center gap-2">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                            Hubungi via WhatsApp
                        </a>
                    @endif
                    
                    <div class="mt-8 border-t border-gray-100 pt-6">
                        <div class="flex items-center gap-4 text-sm font-medium text-gray-600">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Pembayaran Aman
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Bantuan 24/7
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-layouts.app>
