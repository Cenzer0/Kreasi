<x-layouts.app>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <!-- Header -->
            <div class="bg-kreasi-50 px-6 py-6 border-b border-kreasi-100">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-kreasi-500 rounded-full flex items-center justify-center text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Pembayaran Tiket</h1>
                        <p class="text-sm text-gray-500">Invoice: <span class="font-mono font-medium text-kreasi-600">{{ $booking->invoice_no }}</span></p>
                    </div>
                </div>
            </div>

            <div class="p-6 md:p-8">
                @if (session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                        <p class="text-sm text-red-700">{{ session('error') }}</p>
                    </div>
                @endif

                @error('proof_of_payment')
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg">
                        <p class="text-sm text-red-700">{{ $message }}</p>
                    </div>
                @enderror

                <!-- Payment Amount -->
                <div class="bg-gray-50 rounded-xl p-6 mb-8 border border-gray-100">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Total Tagihan</h3>
                    <div class="text-3xl font-bold text-gray-900 mb-2">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</div>
                    @if($settings && $settings->payment_instructions)
                        <p class="text-sm text-gray-600">{{ $settings->payment_instructions }}</p>
                    @else
                        <p class="text-sm text-gray-600">Mohon transfer tepat sampai 3 digit terakhir untuk memudahkan verifikasi.</p>
                    @endif
                </div>

                <!-- Bank Instructions (Dynamic from AppSettings) -->
                <div class="mb-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 border-b pb-2">Instruksi Transfer</h3>
                    <div class="grid gap-4 md:grid-cols-2">
                        @if($settings && $settings->bank_name_1)
                        <div class="border rounded-xl p-4 flex items-start gap-4">
                            <div class="bg-blue-50 p-2 rounded-lg text-blue-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ $settings->bank_name_1 }}</p>
                                <p class="text-sm text-gray-500 mb-1">{{ $settings->bank_holder_1 }}</p>
                                <div class="flex items-center gap-2 group cursor-pointer" onclick="navigator.clipboard.writeText('{{ $settings->bank_account_1 }}'); this.querySelector('.copy-ok').classList.remove('hidden'); setTimeout(() => this.querySelector('.copy-ok').classList.add('hidden'), 2000)">
                                    <p class="font-mono text-lg text-kreasi-600 font-medium">{{ $settings->bank_account_1 }}</p>
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-kreasi-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    <span class="copy-ok hidden text-xs text-green-600 font-medium">Disalin!</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($settings && $settings->bank_name_2)
                        <div class="border rounded-xl p-4 flex items-start gap-4">
                            <div class="bg-yellow-50 p-2 rounded-lg text-yellow-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path></svg>
                            </div>
                            <div>
                                <p class="font-bold text-gray-900">{{ $settings->bank_name_2 }}</p>
                                <p class="text-sm text-gray-500 mb-1">{{ $settings->bank_holder_2 }}</p>
                                <div class="flex items-center gap-2 group cursor-pointer" onclick="navigator.clipboard.writeText('{{ $settings->bank_account_2 }}'); this.querySelector('.copy-ok').classList.remove('hidden'); setTimeout(() => this.querySelector('.copy-ok').classList.add('hidden'), 2000)">
                                    <p class="font-mono text-lg text-kreasi-600 font-medium">{{ $settings->bank_account_2 }}</p>
                                    <svg class="w-4 h-4 text-gray-400 group-hover:text-kreasi-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    <span class="copy-ok hidden text-xs text-green-600 font-medium">Disalin!</span>
                                </div>
                            </div>
                        </div>
                        @endif

                        @if(!$settings || (!$settings->bank_name_1 && !$settings->bank_name_2))
                        <div class="col-span-2 bg-yellow-50 border border-yellow-200 rounded-xl p-4 text-center">
                            <p class="text-sm text-yellow-700">Informasi rekening belum dikonfigurasi oleh Admin. Silakan hubungi Customer Service untuk info pembayaran.</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Upload Form -->
                <form action="{{ route('checkout.payment.store', $booking->invoice_no) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Bukti Transfer</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-xl hover:border-kreasi-400 transition-colors bg-gray-50">
                            <div class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600 justify-center">
                                    <label for="proof_of_payment" class="relative cursor-pointer bg-white rounded-md font-medium text-kreasi-600 hover:text-kreasi-500 focus-within:outline-none px-2 py-1">
                                        <span>Pilih file gambar</span>
                                        <input id="proof_of_payment" name="proof_of_payment" type="file" class="sr-only" accept="image/jpeg,image/png,image/jpg" required onchange="document.getElementById('file-name').textContent = this.files[0].name">
                                    </label>
                                    <p class="pl-1">atau drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG, max 2MB</p>
                                <p id="file-name" class="text-sm font-semibold text-kreasi-600 mt-2 truncate max-w-xs mx-auto"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8">
                        <button type="submit" class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-xl shadow-sm leading-5 font-bold text-white bg-kreasi-500 hover:bg-kreasi-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-kreasi-500 transition-colors">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                            Kirim Bukti Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
