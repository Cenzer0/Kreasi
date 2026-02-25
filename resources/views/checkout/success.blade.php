<x-layouts.app>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
         x-data="statusSync('{{ route('dashboard.booking.status', $booking->invoice_no) }}', '{{ $booking->payment_status }}')"
         x-init="startPolling()">
        
        <div class="text-center mb-12">
            <!-- Dynamic Icon based on status -->
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-full mb-6 transition-all duration-500"
                 :class="statusIcon.bgClass">
                <template x-if="status === 'paid'">
                    <svg class="w-10 h-10 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </template>
                <template x-if="status === 'pending'">
                    <svg class="w-10 h-10 text-yellow-500 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </template>
                <template x-if="status === 'cancelled'">
                    <svg class="w-10 h-10 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </template>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-4" x-text="statusTitle"></h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto" x-text="statusDescription"></p>
        </div>

        <!-- Realtime Status Notification Banner -->
        <div x-show="statusChanged" x-transition.duration.500ms class="mb-6 p-4 rounded-xl border-2 flex items-center gap-3 animate-bounce-once"
             :class="status === 'paid' ? 'bg-green-50 border-green-300 text-green-800' : 'bg-red-50 border-red-300 text-red-800'">
            <svg x-show="status === 'paid'" class="w-6 h-6 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <svg x-show="status === 'cancelled'" class="w-6 h-6 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 16.5c-.77.833.192 2.5 1.732 2.5z"></path></svg>
            <span class="font-bold" x-text="status === 'paid' ? '🎉 Pembayaran Anda telah diverifikasi! E-Ticket tersedia.' : '❌ Pesanan Anda telah dibatalkan oleh Admin.'"></span>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-8">
            <div class="p-6 md:p-8 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">{{ $booking->schedule->tour->name }}</h2>
                    <p class="text-gray-500">{{ \Carbon\Carbon::parse($booking->schedule->departure_date)->translatedFormat('d F Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 mb-1">Status Pembayaran</p>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium transition-all duration-500"
                          :class="statusBadge.classes">
                        <span class="w-2 h-2 mr-2 rounded-full" :class="statusBadge.dotClass"></span>
                        <span x-text="statusBadge.text"></span>
                    </span>
                </div>
            </div>

            <div class="bg-gray-50 p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Detail Pemesanan</h3>
                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">No. Invoice</dt>
                                <dd class="font-medium text-gray-900">{{ $booking->invoice_no }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Jumlah Peserta</dt>
                                <dd class="font-medium text-gray-900">{{ $booking->participants->count() }} Orang</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Tanggal Booking</dt>
                                <dd class="font-medium text-gray-900">{{ $booking->created_at->format('d M Y, H:i') }}</dd>
                            </div>
                        </dl>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Ringkasan Biaya</h3>
                        <dl class="space-y-3">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Total Tiket Tour</dt>
                                <dd class="font-medium text-gray-900">Rp {{ number_format($booking->total_tour_price, 0, ',', '.') }}</dd>
                            </div>
                            @if($booking->total_addon_price > 0)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Total Add-Ons</dt>
                                <dd class="font-medium text-gray-900">Rp {{ number_format($booking->total_addon_price, 0, ',', '.') }}</dd>
                            </div>
                            @endif
                            @if($booking->discount_amount > 0)
                            <div class="flex justify-between text-green-600">
                                <dt>Diskon Voucher</dt>
                                <dd class="font-medium">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</dd>
                            </div>
                            @endif
                            <div class="pt-3 border-t border-gray-200 flex justify-between">
                                <dt class="text-base font-bold text-gray-900">Total Dibayar</dt>
                                <dd class="text-base font-bold text-kreasi-600">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center space-x-4">
            <!-- E-Ticket button appears when paid -->
            <template x-if="status === 'paid'">
                <a href="{{ route('dashboard.booking.eticket', $booking->invoice_no) }}" target="_blank" class="inline-flex justify-center items-center py-3 px-6 border border-transparent rounded-xl shadow-lg shadow-green-500/30 text-sm font-bold text-white bg-green-500 hover:bg-green-600 transition-all hover:-translate-y-0.5">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Download E-Ticket
                </a>
            </template>
            <a href="{{ route('dashboard') }}" class="inline-flex justify-center items-center py-3 px-6 border border-gray-300 rounded-xl shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                Ke Dashboard Pesanan Saya
            </a>
            <a href="/" class="inline-flex justify-center items-center py-3 px-6 border border-transparent rounded-xl shadow-sm text-sm font-medium text-white bg-kreasi-500 hover:bg-kreasi-600 transition-colors">
                Cari Tour Lainnya
            </a>
        </div>

        <!-- Live Sync Indicator -->
        <div class="text-center mt-8" x-show="status === 'pending'">
            <div class="inline-flex items-center gap-2 text-sm text-gray-400">
                <span class="flex h-3 w-3 relative">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                </span>
                Sinkronisasi otomatis — halaman ini akan ter-update saat admin memverifikasi pembayaran
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('statusSync', (pollUrl, initialStatus) => ({
                status: initialStatus,
                statusChanged: false,
                pollInterval: null,

                startPolling() {
                    // Only poll if status is still pending
                    if (this.status !== 'pending') return;

                    this.pollInterval = setInterval(async () => {
                        try {
                            const res = await fetch(pollUrl, {
                                headers: { 'Accept': 'application/json' }
                            });
                            const data = await res.json();

                            if (data.payment_status !== this.status) {
                                this.status = data.payment_status;
                                this.statusChanged = true;
                                this.stopPolling();

                                // Play notification sound
                                this.playNotification();
                            }
                        } catch (e) { /* silent fail, retry next interval */ }
                    }, 5000); // Poll every 5 seconds
                },

                stopPolling() {
                    if (this.pollInterval) {
                        clearInterval(this.pollInterval);
                        this.pollInterval = null;
                    }
                },

                playNotification() {
                    try {
                        const ctx = new (window.AudioContext || window.webkitAudioContext)();
                        const osc = ctx.createOscillator();
                        const gain = ctx.createGain();
                        osc.connect(gain);
                        gain.connect(ctx.destination);
                        osc.frequency.value = this.status === 'paid' ? 880 : 440;
                        gain.gain.value = 0.1;
                        osc.start();
                        setTimeout(() => { osc.stop(); ctx.close(); }, 300);
                    } catch(e) {}
                },

                get statusIcon() {
                    const map = {
                        pending: { bgClass: 'bg-yellow-100' },
                        paid: { bgClass: 'bg-green-100' },
                        cancelled: { bgClass: 'bg-red-100' },
                    };
                    return map[this.status] || map.pending;
                },

                get statusTitle() {
                    const map = {
                        pending: 'Pesanan Berhasil Dibuat!',
                        paid: '🎉 Pembayaran Terverifikasi!',
                        cancelled: 'Pesanan Dibatalkan',
                    };
                    return map[this.status] || map.pending;
                },

                get statusDescription() {
                    const map = {
                        pending: 'Terima kasih telah memesan tour di Kreasi. Bukti pembayaran Anda sedang kami proses untuk verifikasi.',
                        paid: 'Pembayaran Anda telah dikonfirmasi. E-Ticket Anda sudah siap diunduh!',
                        cancelled: 'Maaf, pesanan Anda telah dibatalkan oleh Admin. Silakan hubungi Customer Service untuk informasi lebih lanjut.',
                    };
                    return map[this.status] || map.pending;
                },

                get statusBadge() {
                    const map = {
                        pending: { classes: 'bg-yellow-100 text-yellow-800', dotClass: 'bg-yellow-400 animate-pulse', text: 'Menunggu Verifikasi' },
                        paid: { classes: 'bg-green-100 text-green-800', dotClass: 'bg-green-400', text: 'Dibayar ✓' },
                        cancelled: { classes: 'bg-red-100 text-red-800', dotClass: 'bg-red-400', text: 'Dibatalkan' },
                    };
                    return map[this.status] || map.pending;
                },

                destroy() {
                    this.stopPolling();
                }
            }));
        });
    </script>
</x-layouts.app>
