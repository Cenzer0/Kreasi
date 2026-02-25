<x-layouts.app>
    <x-slot name="title">Detail Pesanan {{ $booking->invoice_no }} | Kreasi Tour</x-slot>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
         x-data="bookingSync('{{ route('dashboard.booking.status', $booking->invoice_no) }}', '{{ $booking->payment_status }}')"
         x-init="startPolling()">
        
        <!-- Back Button -->
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-900 transition-colors mb-6 font-medium">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Dashboard
        </a>

        <!-- Realtime Status Change Banner -->
        <div x-show="statusChanged" x-transition.duration.500ms class="mb-6 p-4 rounded-xl border-2 flex items-center gap-3"
             :class="status === 'paid' ? 'bg-green-50 border-green-300 text-green-800' : 'bg-red-50 border-red-300 text-red-800'">
            <svg x-show="status === 'paid'" class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <svg x-show="status === 'cancelled'" class="w-6 h-6 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
            <span class="font-bold" x-text="status === 'paid' ? '🎉 Pembayaran telah diverifikasi! E-Ticket tersedia untuk diunduh.' : '❌ Pesanan dibatalkan oleh Admin.'"></span>
        </div>

        <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
            <!-- Header Status -->
            <div class="p-6 sm:p-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-100 bg-gray-50/50">
                <div>
                    <h1 class="text-2xl font-black text-gray-900 mb-1">Invoice {{ $booking->invoice_no }}</h1>
                    <p class="text-sm text-gray-500">Dipesan pada {{ $booking->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="flex flex-col items-end gap-2">
                    <span class="px-4 py-1.5 rounded-full text-sm font-bold uppercase tracking-wider shadow-sm transition-all duration-500"
                          :class="statusBadgeClass">
                        <span x-text="statusLabel"></span>
                    </span>
                    <!-- E-Ticket button (shows when paid) -->
                    <template x-if="status === 'paid'">
                        <a href="{{ route('dashboard.booking.eticket', $booking->invoice_no) }}" target="_blank" class="inline-flex items-center gap-1.5 text-sm font-bold text-kreasi-600 hover:text-kreasi-700 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Download E-Ticket
                        </a>
                    </template>
                </div>
            </div>

            <div class="p-6 sm:p-8 space-y-8">
                
                <!-- Destinasi Details -->
                <div class="flex flex-col sm:flex-row gap-6 bg-kreasi-50 p-6 rounded-2xl border border-kreasi-100">
                    <div class="w-full sm:w-1/3 aspect-video sm:aspect-square rounded-xl overflow-hidden shrink-0">
                        @if($booking->schedule->tour->thumbnail)
                            <img src="{{ Storage::url($booking->schedule->tour->thumbnail) }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <span class="text-xs font-bold text-kreasi-600 uppercase tracking-widest bg-kreasi-100 px-2 py-1 rounded inline-block mb-2">{{ $booking->schedule->tour->location }}</span>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $booking->schedule->tour->name }}</h2>
                        <div class="space-y-2 mt-4 text-sm text-gray-700">
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <span><strong>Jadwal:</strong> {{ \Carbon\Carbon::parse($booking->schedule->departure_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($booking->schedule->return_date)->format('d M Y') }} ({{ $booking->schedule->tour->duration_days }} Hari)</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                <span><strong>Peserta:</strong> {{ $booking->participants->count() }} Orang</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Info Peserta -->
                <div>
                    <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Daftar Peserta</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($booking->participants as $index => $participant)
                            <div class="bg-gray-50 border border-gray-100 rounded-xl p-4 flex gap-4">
                                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center font-bold text-gray-500 shadow-sm shrink-0">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm">{{ $participant->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ $participant->phone }} &middot; {{ $participant->age }} th
                                        @if($participant->shirt_size)
                                            &middot; Size {{ $participant->shirt_size }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Layanan Tambahan -->
                @if($booking->addons->count() > 0)
                <div>
                    <h3 class="font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Layanan Tambahan</h3>
                    <ul class="space-y-3">
                        @foreach($booking->addons as $bAddon)
                            <li class="flex justify-between items-center text-sm border-b border-gray-50 pb-2">
                                <div>
                                    <span class="font-medium text-gray-800">{{ $bAddon->addon->name }}</span>
                                    <span class="text-gray-500 ml-2">x{{ $bAddon->qty }}</span>
                                </div>
                                <span class="font-semibold text-gray-900">Rp {{ number_format($bAddon->subtotal, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <!-- Total -->
                <div class="bg-gray-900 text-white rounded-2xl p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">Total Biaya Perjalanan</p>
                        <ul class="text-xs text-gray-500 space-y-1">
                            <li>Paket Dasar: Rp {{ number_format($booking->total_tour_price, 0, ',', '.') }}</li>
                            <li>Layanan Tambahan: Rp {{ number_format($booking->total_addon_price, 0, ',', '.') }}</li>
                            @if($booking->discount_amount > 0)
                            <li class="text-green-400">Diskon: - Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</li>
                            @endif
                        </ul>
                    </div>
                    <div class="text-right">
                        <span class="text-3xl font-black">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</span>
                    </div>
                </div>

                <!-- Pending Payment Notice -->
                <div x-show="status === 'pending'" x-transition class="p-4 bg-yellow-50 border border-yellow-200 rounded-xl text-yellow-800 text-sm text-center font-medium">
                    ⏳ Pesanan ini sedang menunggu verifikasi pembayaran oleh Admin.
                    <div class="mt-2 inline-flex items-center gap-2 text-xs text-yellow-600">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                        Status akan ter-update otomatis
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bookingSync', (pollUrl, initialStatus) => ({
                status: initialStatus,
                statusChanged: false,
                pollInterval: null,

                startPolling() {
                    if (this.status !== 'pending') return;

                    this.pollInterval = setInterval(async () => {
                        try {
                            const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
                            const data = await res.json();

                            if (data.payment_status !== this.status) {
                                this.status = data.payment_status;
                                this.statusChanged = true;
                                this.stopPolling();
                                this.playNotification();
                            }
                        } catch (e) {}
                    }, 5000);
                },

                stopPolling() {
                    if (this.pollInterval) { clearInterval(this.pollInterval); this.pollInterval = null; }
                },

                playNotification() {
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain); gain.connect(ctx.destination);
                        osc.frequency.value = this.status === 'paid' ? 880 : 440;
                        gain.gain.value = 0.1;
                        osc.start();
                        setTimeout(() => { osc.stop(); ctx.close(); }, 300);
                    } catch(e) {}
                },

                get statusBadgeClass() {
                    const m = {
                        paid: 'bg-green-100 text-green-700',
                        cancelled: 'bg-red-100 text-red-700',
                        pending: 'bg-yellow-100 text-yellow-700',
                    };
                    return m[this.status] || m.pending;
                },
                get statusLabel() {
                    const m = { paid: 'PAID ✓', cancelled: 'CANCELLED', pending: 'PENDING' };
                    return m[this.status] || m.pending;
                },

                destroy() { this.stopPolling(); }
            }));
        });
    </script>
</x-layouts.app>
