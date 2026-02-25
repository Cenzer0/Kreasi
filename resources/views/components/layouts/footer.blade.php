<footer class="bg-gray-900 text-gray-300 py-12 border-t-4 border-kreasi-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="col-span-1 md:col-span-1">
                <a href="/" class="flex items-center gap-3 mb-4 group">
                    <img src="{{ asset('images/logo.png') }}" alt="Kreasi Tour Logo" class="w-16 h-16 rounded-xl object-contain shadow-sm transition-transform group-hover:scale-105 p-1 bg-black">
                </a>
                <p class="text-sm text-gray-400 mb-6 leading-relaxed">
                    Kami hadir untuk memberikan pengalaman perjalanan tidak terlupakan dengan pelayanan profesional dan destinasi terbaik.
                </p>
            </div>
            
            <div class="col-span-1">
                <h3 class="text-white text-md font-semibold mb-4 uppercase tracking-wider">Layanan Kami</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Paket Domestik</a></li>
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Paket Internasional</a></li>
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Open Trip</a></li>
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Private Tour</a></li>
                </ul>
            </div>
            
            <div class="col-span-1">
                <h3 class="text-white text-md font-semibold mb-4 uppercase tracking-wider">Perusahaan</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Kebijakan Privasi</a></li>
                    <li><a href="#" class="hover:text-kreasi-400 transition-colors">Panduan Pembayaran</a></li>
                </ul>
            </div>

            <div class="col-span-1">
                <h3 class="text-white text-md font-semibold mb-4 uppercase tracking-wider">Hubungi Kami</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-kreasi-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        <span class="text-gray-400">Jl. Pariwisata No. 123, Jakarta Selatan, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span class="text-gray-400">hello@kreasitour.com</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span class="text-gray-400">+62 812 3456 7890</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="mt-12 pt-8 border-t border-gray-800 text-sm text-center text-gray-500 flex flex-col md:flex-row justify-between items-center">
            <p>&copy; {{ date('Y') }} Kreasi Tour and Travel. Hak Cipta Dilindungi.</p>
            <div class="flex space-x-4 mt-4 md:mt-0">
                <a href="#" class="text-gray-500 hover:text-kreasi-400 transition-colors">Instagram</a>
                <a href="#" class="text-gray-500 hover:text-kreasi-400 transition-colors">Facebook</a>
                <a href="#" class="text-gray-500 hover:text-kreasi-400 transition-colors">Twitter</a>
            </div>
        </div>
    </div>
</footer>
