<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>E-Ticket {{ $booking->invoice_no }}</title>
    <style>
        body { font-family: sans-serif; font-size: 14px; line-height: 1.5; color: #333; }
        .header { border-bottom: 2px solid #eb5e28; padding-bottom: 20px; margin-bottom: 20px; }
        .logo { font-size: 24px; font-weight: bold; color: #eb5e28; }
        .invoice-title { float: right; font-size: 20px; color: #666; }
        .box { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; background: #f9f9f9; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #fcece5; color: #333; }
        .text-right { text-align: right; }
        .total { font-weight: bold; font-size: 18px; color: #eb5e28; border-top: 2px solid #ddd; }
    </style>
</head>
<body>
    <div class="header">
        <span class="logo">KREASI TOUR & TRAVEL</span>
        <span class="invoice-title">E-TICKET & INVOICE</span>
    </div>

    <table>
        <tr>
            <td>
                <strong>No. Pesanan:</strong> <br> {{ $booking->invoice_no }}<br><br>
                <strong>Tanggal Pemesanan:</strong> <br> {{ $booking->created_at->format('d M Y') }}
            </td>
            <td class="text-right">
                <strong>Status Pembayaran:</strong> <br> {{ strtoupper($booking->payment_status) }}<br><br>
                <strong>Data Pemesan:</strong> <br> {{ auth()->user()->name }} ({{ auth()->user()->email }})
            </td>
        </tr>
    </table>

    <div class="box">
        <h3 style="margin-top:0;">Detail Perjalanan</h3>
        <strong>Paket:</strong> {{ $booking->schedule->tour->name }} <br>
        <strong>Lokasi:</strong> {{ $booking->schedule->tour->location }} <br>
        <strong>Jadwal:</strong> {{ \Carbon\Carbon::parse($booking->schedule->departure_date)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($booking->schedule->return_date)->format('d M Y') }}
    </div>

    <h4>Daftar Peserta</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Peserta</th>
                <th>ID/Phone</th>
                <th>Usia</th>
                <th>Gender</th>
            </tr>
        </thead>
        <tbody>
            @foreach($booking->participants as $index => $participant)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $participant->name }}</td>
                <td>{{ $participant->phone }}</td>
                <td>{{ $participant->age }} th</td>
                <td>{{ $participant->gender === 'male' ? 'L' : 'P' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <h4>Rincian Biaya</h4>
    <table>
        <tbody>
            <tr>
                <td>Paket Dasar ({{ $booking->participants->count() }} Orang)</td>
                <td class="text-right">Rp {{ number_format($booking->total_tour_price, 0, ',', '.') }}</td>
            </tr>
            @if($booking->addOns->count() > 0)
                @foreach($booking->addOns as $bAddon)
                <tr>
                    <td>Layanan: {{ $bAddon->addOn->name }} (x{{ $bAddon->qty }})</td>
                    <td class="text-right">Rp {{ number_format($bAddon->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            @endif
            @if($booking->discount_amount > 0)
            <tr>
                <td>Diskon Promo</td>
                <td class="text-right" style="color:red;">- Rp {{ number_format($booking->discount_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr>
                <td class="total">GRAND TOTAL</td>
                <td class="text-right total">Rp {{ number_format($booking->grand_total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <div style="text-align:center; font-size: 12px; color:#999; margin-top: 50px;">
        Terima kasih telah mempercayakan perjalanan Anda bersama Kreasi Tour & Travel.<br>
        Dokumen ini dibuat otomatis secara digital oleh sistem.
    </div>
</body>
</html>
