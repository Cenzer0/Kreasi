<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with(['schedule.tour'])
            ->latest()
            ->paginate(10);

        return view('dashboard', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        
        $booking->load(['schedule.tour', 'participants', 'addons.addon']);
        
        return view('dashboard.show', compact('booking'));
    }

    public function eticket(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);
        abort_if($booking->payment_status !== 'paid', 403, 'E-Ticket belum tersedia. Selesaikan pembayaran.');
        
        $booking->load(['schedule.tour', 'participants', 'addons.addon']);
        
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('dashboard.eticket', compact('booking'));
        
        return $pdf->download('E-Ticket_'.$booking->invoice_no.'.pdf');
    }

    // AJAX endpoint for real-time status polling
    public function checkStatus(Booking $booking)
    {
        abort_if($booking->user_id !== auth()->id(), 403);

        return response()->json([
            'payment_status' => $booking->payment_status,
            'updated_at' => $booking->updated_at->toISOString(),
        ]);
    }
}
