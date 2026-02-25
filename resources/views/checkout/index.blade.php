<x-layouts.app>
    <div class="bg-gray-50 min-h-screen py-12" x-data="checkoutForm({{ $schedule->tour->price_start }}, {{ $schedule->available_seat }})">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="{{ route('front.detail', $schedule->tour->slug) }}" class="inline-flex items-center text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="mr-2 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali ke Detail Tour
                </a>
            </div>

            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                    <ul class="list-disc list-inside text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <h1 class="text-3xl font-bold text-gray-900 mb-8">Selesaikan Pemesanan Anda</h1>

            <form action="{{ route('checkout.store', $schedule->id) }}" method="POST" id="checkout-form">
                @csrf
                <div class="lg:grid lg:grid-cols-12 lg:gap-x-12 items-start">
                    
                    <!-- Left Column -->
                    <div class="lg:col-span-8 space-y-8">
                        
                        {{-- ===== 1. DATA PESERTA ===== --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50 flex justify-between items-center">
                                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                    Data Peserta
                                </h2>
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Sisa Kuota: {{ $schedule->available_seat }}</span>
                            </div>
                            <div class="p-6">
                                <template x-for="(participant, index) in participants" :key="participant.id">
                                    <div class="mb-6 pb-6 border-b border-gray-100 last:border-0 last:mb-0 last:pb-0 relative group">
                                        <div class="flex justify-between items-center mb-4">
                                            <h3 class="text-base font-semibold text-gray-700">Peserta <span x-text="index + 1"></span></h3>
                                            <button type="button" @click="removeParticipant(participant.id)" x-show="participants.length > 1" class="text-red-500 hover:bg-red-50 p-1.5 rounded-lg opacity-0 group-hover:opacity-100 transition-all text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                Hapus
                                            </button>
                                        </div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                                <input type="text" x-model="participant.name" :name="'participants['+index+'][name]'" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-kreasi-500 focus:ring-kreasi-500 sm:text-sm">
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp</label>
                                                <input type="text" x-model="participant.phone" :name="'participants['+index+'][phone]'" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-kreasi-500 focus:ring-kreasi-500 sm:text-sm">
                                            </div>
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Umur</label>
                                                    <input type="number" x-model="participant.age" :name="'participants['+index+'][age]'" required min="1" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-kreasi-500 focus:ring-kreasi-500 sm:text-sm">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                                    <select x-model="participant.gender" :name="'participants['+index+'][gender]'" required class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-kreasi-500 focus:ring-kreasi-500 sm:text-sm">
                                                        <option value="L">Laki-laki</option>
                                                        <option value="P">Perempuan</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="block text-sm font-medium text-gray-700 mb-1">Ukuran Kaos <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                                <select x-model="participant.shirt_size" :name="'participants['+index+'][shirt_size]'" class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-kreasi-500 focus:ring-kreasi-500 sm:text-sm">
                                                    <option value="">Pilih Ukuran</option>
                                                    <option value="S">S</option><option value="M">M</option><option value="L">L</option><option value="XL">XL</option><option value="XXL">XXL</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                <div class="mt-6">
                                    <button type="button" @click="addParticipant()" x-show="participants.length < maxSeats" class="w-full py-3 px-4 border-2 border-dashed border-gray-300 rounded-xl text-sm font-bold text-gray-600 hover:text-kreasi-500 hover:border-kreasi-300 hover:bg-kreasi-50/50 transition-colors flex justify-center items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        Tambah Peserta Lain
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- ===== 2. PILIH HOTEL ===== --}}
                        @if($hotels->count() > 0)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                    Pilih Hotel / Penginapan <span class="text-gray-400 font-normal text-sm">(Opsional)</span>
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($hotels as $hotel)
                                    <label class="relative flex cursor-pointer rounded-2xl border bg-white p-4 shadow-sm transition-all has-[:checked]:border-kreasi-500 has-[:checked]:ring-1 has-[:checked]:ring-kreasi-500 has-[:checked]:bg-kreasi-50 border-gray-200 hover:border-kreasi-300">
                                        <input type="radio" name="hotel_id" value="{{ $hotel->id }}" class="peer sr-only">
                                        <div class="flex gap-4 w-full">
                                            @if($hotel->photo_url)
                                            <img src="{{ asset('storage/' . $hotel->photo_url) }}" class="w-16 h-16 rounded-xl object-cover flex-shrink-0 bg-gray-100">
                                            @endif
                                            <div class="flex-1">
                                                <p class="font-bold text-gray-900">{{ $hotel->name }}</p>
                                                <p class="text-xs text-gray-500 truncate">{{ $hotel->address }}</p>
                                                @if($hotel->rating)
                                                <div class="flex items-center gap-1 mt-1">
                                                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                                    <span class="text-xs font-medium text-gray-600">{{ $hotel->rating }}</span>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        <svg class="h-6 w-6 text-kreasi-600 peer-checked:block opacity-0 peer-checked:opacity-100 transition-opacity flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                                        </svg>
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- ===== 3. ADD-ONS ===== --}}
                        @if($addons->count() > 0)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                    Layanan Tambahan (Add-Ons)
                                </h2>
                                <p class="text-sm text-gray-500 mt-1">Tambah katering, souvenir, transportasi, dan lainnya.</p>
                            </div>
                            <div class="p-6">
                                @php
                                    $categories = $addons->groupBy('category');
                                @endphp
                                @foreach($categories as $categoryName => $categoryAddons)
                                <div class="mb-6 last:mb-0">
                                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 flex items-center gap-2">
                                        @if(strtolower($categoryName) === 'catering' || strtolower($categoryName) === 'makanan')
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"></path></svg>
                                        @else
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                        @endif
                                        {{ $categoryName }}
                                    </h3>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @foreach($categoryAddons as $addon)
                                        @php $addonIdx = $addons->search(fn($a) => $a->id === $addon->id); @endphp
                                        <div class="border rounded-xl p-4 flex flex-col justify-between hover:border-kreasi-400 transition-colors bg-white">
                                            <div>
                                                <h4 class="font-bold text-gray-900 mb-1">{{ $addon->name }}</h4>
                                                <p class="text-xs text-gray-500 mb-3 line-clamp-2">{!! strip_tags($addon->description) !!}</p>
                                                <p class="font-bold text-kreasi-600">Rp {{ number_format($addon->price, 0, ',', '.') }}</p>
                                                @if($addon->minimum_order && $addon->minimum_order > 1)
                                                <p class="text-xs text-amber-600 font-medium mt-1">⚠️ Min. order: {{ $addon->minimum_order }} item</p>
                                                @endif
                                            </div>
                                            <div class="flex items-center justify-between border-t pt-4 mt-4">
                                                <span class="text-sm text-gray-600 font-medium">Jumlah:</span>
                                                <div class="flex items-center bg-gray-100 rounded-lg">
                                                    <button type="button" @click="updateAddonQty({{ $addon->id }}, -1)" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:text-kreasi-500 transition-colors"><span class="text-lg">−</span></button>
                                                    <input type="number" readonly min="0" x-model="addonList[{{ $addon->id }}].qty" class="w-10 h-8 text-center bg-transparent border-none text-sm font-bold focus:ring-0 p-0">
                                                    <button type="button" @click="updateAddonQty({{ $addon->id }}, 1)" class="w-8 h-8 flex items-center justify-center text-gray-600 hover:text-kreasi-500 transition-colors"><span class="text-lg">+</span></button>
                                                </div>
                                                <template x-if="addonList[{{ $addon->id }}].qty > 0">
                                                    <div>
                                                        <input type="hidden" name="addons[{{ $addonIdx }}][id]" value="{{ $addon->id }}">
                                                        <input type="hidden" name="addons[{{ $addonIdx }}][qty]" x-bind:value="addonList[{{ $addon->id }}].qty">
                                                    </div>
                                                </template>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        {{-- ===== 4. KODE VOUCHER ===== --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                            <div class="px-6 py-5 border-b border-gray-100 bg-gray-50/50">
                                <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-kreasi-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                                    Kode Promo / Voucher
                                </h2>
                            </div>
                            <div class="p-6">
                                <div class="flex gap-3">
                                    <input type="text" name="voucher_code" x-model="voucherCode" placeholder="Masukkan kode voucher..." class="flex-1 rounded-xl border-gray-300 shadow-sm focus:border-kreasi-500 focus:ring-kreasi-500 sm:text-sm uppercase" style="text-transform: uppercase;">
                                    <button type="button" @click="applyVoucher()" :disabled="voucherLoading" class="px-6 py-2 bg-gray-900 text-white rounded-xl text-sm font-bold hover:bg-gray-800 transition-colors disabled:opacity-50 flex items-center gap-2">
                                        <svg x-show="voucherLoading" class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                                        Terapkan
                                    </button>
                                </div>
                                <!-- Voucher Message -->
                                <div x-show="voucherMessage" x-transition class="mt-3 p-3 rounded-lg text-sm font-medium" :class="voucherValid ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'">
                                    <span x-text="voucherMessage"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Order Summary -->
                    <div class="lg:col-span-4 mt-8 lg:mt-0 relative">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden sticky top-28">
                            <div class="p-6 bg-gray-900 text-white">
                                <h3 class="text-lg font-bold">Ringkasan Pesanan</h3>
                            </div>
                            <div class="p-6">
                                <div class="flex gap-4 mb-6 pb-6 border-b border-gray-100">
                                    @if($schedule->tour->thumbnail)
                                    <img src="{{ asset('storage/' . $schedule->tour->thumbnail) }}" alt="{{ $schedule->tour->name }}" class="w-20 h-20 rounded-xl object-cover bg-gray-100 flex-shrink-0">
                                    @endif
                                    <div>
                                        <h4 class="font-bold text-gray-900 leading-tight mb-1">{{ $schedule->tour->name }}</h4>
                                        <p class="text-sm text-gray-500 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            {{ $schedule->departure_date->translatedFormat('d M Y') }}
                                        </p>
                                    </div>
                                </div>

                                <dl class="space-y-3 text-sm">
                                    <div class="flex justify-between items-center text-gray-600">
                                        <dt>Harga Paket</dt>
                                        <dd>Rp {{ number_format($schedule->tour->price_start, 0, ',', '.') }} <span class="text-xs">x <span x-text="participants.length"></span></span></dd>
                                    </div>
                                    <div class="flex justify-between items-center text-gray-900 font-bold">
                                        <dt>Subtotal Tour</dt>
                                        <dd>Rp <span x-text="formatCurrency(subtotalTour)"></span></dd>
                                    </div>
                                    
                                    <template x-if="subtotalAddons > 0">
                                        <div class="flex justify-between items-center text-gray-600 pt-2 border-t border-dashed border-gray-100">
                                            <dt>Add-Ons</dt>
                                            <dd>Rp <span x-text="formatCurrency(subtotalAddons)"></span></dd>
                                        </div>
                                    </template>

                                    <template x-if="discountAmount > 0">
                                        <div class="flex justify-between items-center text-green-600 font-medium pt-2 border-t border-dashed border-gray-100">
                                            <dt>Diskon Voucher</dt>
                                            <dd>- Rp <span x-text="formatCurrency(discountAmount)"></span></dd>
                                        </div>
                                    </template>

                                    <div class="pt-4 border-t-2 border-gray-200 mt-4 flex justify-between items-center">
                                        <dt class="text-base font-bold text-gray-900">Total Pembayaran</dt>
                                        <dd class="text-xl font-bold text-kreasi-600">Rp <span x-text="formatCurrency(grandTotal)"></span></dd>
                                    </div>
                                </dl>

                                <div class="mt-8">
                                    <button type="submit" class="w-full flex justify-center items-center py-4 px-4 border border-transparent rounded-xl shadow-lg shadow-kreasi-500/30 text-sm font-bold text-white bg-kreasi-500 hover:bg-kreasi-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kreasi-500 transition-all hover:-translate-y-0.5">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                                        Selesaikan Pemesanan & Bayar
                                    </button>
                                    <p class="text-xs text-center text-gray-500 mt-3">Dengan menekan tombol, Anda menyetujui syarat & ketentuan Kreasi Tour.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('checkoutForm', (tourPrice, maxSeats) => ({
                tourPrice: tourPrice,
                maxSeats: maxSeats,
                participants: [{ id: Date.now(), name: '', phone: '', age: '', gender: 'L', shirt_size: '' }],
                voucherCode: '',
                voucherValid: false,
                voucherLoading: false,
                voucherMessage: '',
                voucherData: null,
                
                addonList: {
                    @foreach($addons as $addon)
                    {{ $addon->id }}: { qty: 0, price: {{ $addon->price }} },
                    @endforeach
                },

                // Storage key unique per schedule
                storageKey: 'kreasi_checkout_{{ $schedule->id }}',

                init() {
                    // Restore saved data from localStorage
                    const saved = localStorage.getItem(this.storageKey);
                    if (saved) {
                        try {
                            const data = JSON.parse(saved);
                            if (data.participants && data.participants.length > 0) {
                                this.participants = data.participants;
                            }
                            if (data.addonList) {
                                // Merge saved qty into current addon list (prices come from server)
                                for (const id in data.addonList) {
                                    if (this.addonList[id]) {
                                        this.addonList[id].qty = data.addonList[id].qty || 0;
                                    }
                                }
                            }
                            if (data.voucherCode) {
                                this.voucherCode = data.voucherCode;
                            }
                            if (data.voucherData) {
                                this.voucherData = data.voucherData;
                                this.voucherValid = true;
                                this.voucherMessage = 'Voucher "' + this.voucherCode + '" masih aktif.';
                            }
                        } catch(e) { /* ignore corrupt data */ }
                    }

                    // Watch for changes and auto-save
                    this.$watch('participants', () => this.saveToStorage(), { deep: true });
                    this.$watch('addonList', () => this.saveToStorage(), { deep: true });
                    this.$watch('voucherCode', () => this.saveToStorage());
                    this.$watch('voucherData', () => this.saveToStorage());
                },

                saveToStorage() {
                    const data = {
                        participants: this.participants,
                        addonList: {},
                        voucherCode: this.voucherCode,
                        voucherData: this.voucherData,
                    };
                    // Only save qty (not price, price comes from server)
                    for (const id in this.addonList) {
                        data.addonList[id] = { qty: this.addonList[id].qty };
                    }
                    localStorage.setItem(this.storageKey, JSON.stringify(data));
                },

                clearStorage() {
                    localStorage.removeItem(this.storageKey);
                },

                addParticipant() {
                    if (this.participants.length < this.maxSeats) {
                        this.participants.push({ id: Date.now(), name: '', phone: '', age: '', gender: 'L', shirt_size: '' });
                    }
                },
                removeParticipant(id) {
                    if (this.participants.length > 1) {
                        this.participants = this.participants.filter(p => p.id !== id);
                    }
                },
                updateAddonQty(id, change) {
                    let newQty = this.addonList[id].qty + change;
                    if (newQty >= 0) this.addonList[id].qty = newQty;
                },

                async applyVoucher() {
                    if (!this.voucherCode.trim()) {
                        this.voucherMessage = 'Masukkan kode voucher terlebih dahulu.';
                        this.voucherValid = false;
                        this.voucherData = null;
                        return;
                    }
                    this.voucherLoading = true;
                    this.voucherMessage = '';
                    try {
                        const res = await fetch('{{ route("checkout.validate-voucher") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ code: this.voucherCode.trim().toUpperCase() })
                        });
                        const data = await res.json();
                        this.voucherValid = data.valid;
                        this.voucherMessage = data.message;
                        if (data.valid) {
                            this.voucherData = {
                                discount_type: data.discount_type,
                                discount_value: data.discount_value,
                                maximum_discount: data.maximum_discount,
                                minimum_transaction: data.minimum_transaction,
                            };
                        } else {
                            this.voucherData = null;
                        }
                    } catch (e) {
                        this.voucherMessage = 'Terjadi kesalahan jaringan. Silakan coba lagi.';
                        this.voucherValid = false;
                        this.voucherData = null;
                    }
                    this.voucherLoading = false;
                },

                removeVoucher() {
                    this.voucherCode = '';
                    this.voucherValid = false;
                    this.voucherMessage = '';
                    this.voucherData = null;
                },

                get subtotalTour() { return this.tourPrice * this.participants.length; },
                get subtotalAddons() {
                    let total = 0;
                    for (const id in this.addonList) total += (this.addonList[id].qty * this.addonList[id].price);
                    return total;
                },
                get discountAmount() {
                    if (!this.voucherData) return 0;
                    const sub = this.subtotalTour + this.subtotalAddons;
                    if (this.voucherData.minimum_transaction && sub < this.voucherData.minimum_transaction) return 0;
                    let disc = 0;
                    if (this.voucherData.discount_type === 'percentage') {
                        disc = (sub * this.voucherData.discount_value) / 100;
                        if (this.voucherData.maximum_discount && disc > this.voucherData.maximum_discount) disc = this.voucherData.maximum_discount;
                    } else {
                        disc = this.voucherData.discount_value;
                    }
                    return Math.min(disc, sub);
                },
                get grandTotal() { return Math.max(0, (this.subtotalTour + this.subtotalAddons) - this.discountAmount); },
                formatCurrency(v) { return new Intl.NumberFormat('id-ID').format(v); }
            }))
        })

        // Clear checkout storage after successful form submit
        document.getElementById('checkout-form')?.addEventListener('submit', function() {
            const scheduleId = '{{ $schedule->id }}';
            localStorage.removeItem('kreasi_checkout_' + scheduleId);
        });
    </script>
</x-layouts.app>
