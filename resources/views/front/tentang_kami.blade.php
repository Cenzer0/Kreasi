<x-layouts.app>
    <x-slot name="title">Tentang Kami | {{ $setting->name ?? 'Kreasi Tour and Travel' }}</x-slot>

    <!-- Header Section -->
    <div class="bg-black py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-b from-gray-900 to-black opacity-90"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Tentang Kami</h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto">Mengenal lebih dekat perjalanan dan layanan dari {{ $setting->name ?? 'Kreasi Tour and Travel' }}.</p>
        </div>
    </div>

    <!-- Content Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- About Us Text -->
            <div class="prose max-w-none prose-lg text-gray-600">
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Profil Perusahaan</h2>
                @if($setting && $setting->about_us)
                    {!! nl2br(e($setting->about_us)) !!}
                @else
                    <p>Tentang kami sedang dalam proses pembaruan oleh administrator.</p>
                @endif
            </div>

            <!-- Contact Info -->
            <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 h-fit">
                <h3 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h3>
                
                <div class="space-y-6">
                    @if($setting && $setting->contact_address)
                    <div class="flex items-start gap-4">
                        <div class="bg-kreasi-100 p-3 rounded-xl text-kreasi-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Alamat</h4>
                            <p class="text-gray-600">{{ $setting->contact_address }}</p>
                        </div>
                    </div>
                    @endif

                    @if($setting && $setting->contact_phone)
                    <div class="flex items-start gap-4">
                        <div class="bg-kreasi-100 p-3 rounded-xl text-kreasi-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.48-4.08-7.074-6.972l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Telepon / WhatsApp</h4>
                            <p class="text-gray-600">{{ $setting->contact_phone }}</p>
                        </div>
                    </div>
                    @endif

                    @if($setting && $setting->contact_email)
                    <div class="flex items-start gap-4">
                        <div class="bg-kreasi-100 p-3 rounded-xl text-kreasi-500">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Zm0 0c0 1.657 1.007 3 2.25 3S21 13.657 21 12a9 9 0 1 0-2.636 6.364M16.5 12V8.25" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Email</h4>
                            <p class="text-gray-600">{{ $setting->contact_email }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Social Links -->
                @if($setting && ($setting->social_instagram || $setting->social_facebook || $setting->social_tiktok))
                <div class="mt-8 pt-6 border-t border-gray-200">
                    <h4 class="font-bold text-gray-900 mb-4">Media Sosial</h4>
                    <div class="flex gap-4">
                        @if($setting->social_instagram)
                        <a href="{{ $setting->social_instagram }}" target="_blank" class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center hover:bg-kreasi-500 transition-colors">
                            IG
                        </a>
                        @endif
                        @if($setting->social_facebook)
                        <a href="{{ $setting->social_facebook }}" target="_blank" class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center hover:bg-kreasi-500 transition-colors">
                            FB
                        </a>
                        @endif
                        @if($setting->social_tiktok)
                        <a href="{{ $setting->social_tiktok }}" target="_blank" class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center hover:bg-kreasi-500 transition-colors">
                            TK
                        </a>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
