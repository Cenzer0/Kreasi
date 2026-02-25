<?php

namespace App\Http\Controllers;

use App\Models\TourSchedule;
use App\Models\AddOn;
use App\Models\Hotel;
use App\Models\Voucher;
use App\Models\AppSetting;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index(TourSchedule $schedule)
    {
        abort_if(!$schedule->is_active || $schedule->available_seat < 1, 404);

        $schedule->load('tour');
        $addons = AddOn::where('is_active', true)->where('stock', '>', 0)->get();
        $hotels = Hotel::all();

        return view('checkout.index', compact('schedule', 'addons', 'hotels'));
    }

    public function store(Request $request, TourSchedule $schedule)
    {
        $request->validate([
            'participants' => 'required|array|min:1',
            'participants.*.name' => 'required|string',
            'participants.*.phone' => 'required|string',
            'participants.*.age' => 'required|integer|min:1',
            'participants.*.gender' => 'required|in:L,P',
            'participants.*.shirt_size' => 'nullable|string',
            'voucher_code' => 'nullable|string',
            'hotel_id' => 'nullable|exists:hotels,id',
        ]);

        abort_if(!$schedule->is_active || $schedule->available_seat < count($request->participants), 400, 'Kuota tidak cukup.');

        $tourPrice = $schedule->tour->price_start;
        $totalTourPrice = $tourPrice * count($request->participants);
        $totalAddonPrice = 0;

        // Process Add-ons
        $addonsData = [];
        if ($request->has('addons')) {
            foreach ($request->addons as $addonInput) {
                if (isset($addonInput['id']) && isset($addonInput['qty']) && $addonInput['qty'] > 0) {
                    $addon = AddOn::find($addonInput['id']);
                    if ($addon) {
                        // Validate minimum order
                        if ($addon->minimum_order && $addonInput['qty'] < $addon->minimum_order) {
                            return back()->withErrors([
                                'addons' => "Add-on \"{$addon->name}\" membutuhkan minimum order {$addon->minimum_order} item."
                            ])->withInput();
                        }
                        // Validate stock
                        if ($addon->stock && $addonInput['qty'] > $addon->stock) {
                            return back()->withErrors([
                                'addons' => "Stok add-on \"{$addon->name}\" tidak mencukupi (tersisa {$addon->stock})."
                            ])->withInput();
                        }
                        $subtotal = $addon->price * $addonInput['qty'];
                        $totalAddonPrice += $subtotal;
                        $addonsData[] = [
                            'add_on_id' => $addon->id,
                            'qty' => $addonInput['qty'],
                            'subtotal' => $subtotal,
                        ];
                    }
                }
            }
        }

        // Process Voucher
        $discountAmount = 0;
        $voucherId = null;
        if ($request->voucher_code) {
            $voucher = Voucher::where('code', $request->voucher_code)
                ->where('is_active', true)
                ->where('valid_until', '>=', now())
                ->first();

            if ($voucher) {
                $subtotal = $totalTourPrice + $totalAddonPrice;
                if ($subtotal >= ($voucher->minimum_transaction ?? 0)) {
                    if ($voucher->discount_type === 'percentage') {
                        $discountAmount = ($subtotal * $voucher->discount_value) / 100;
                        if ($voucher->maximum_discount && $discountAmount > $voucher->maximum_discount) {
                            $discountAmount = $voucher->maximum_discount;
                        }
                    } else {
                        $discountAmount = $voucher->discount_value;
                    }
                    $voucherId = $voucher->id;
                }
            }
        }

        $grandTotal = max(0, ($totalTourPrice + $totalAddonPrice) - $discountAmount);
        $invoiceNo = 'INV-' . date('Ymd') . '-' . strtoupper(uniqid());

        $booking = \App\Models\Booking::create([
            'invoice_no' => $invoiceNo,
            'user_id' => auth()->id(),
            'tour_schedule_id' => $schedule->id,
            'voucher_id' => $voucherId,
            'total_tour_price' => $totalTourPrice,
            'total_addon_price' => $totalAddonPrice,
            'discount_amount' => $discountAmount,
            'grand_total' => $grandTotal,
            'payment_status' => 'pending',
        ]);

        foreach ($request->participants as $participant) {
            $booking->participants()->create($participant);
        }

        foreach ($addonsData as $addonData) {
            $booking->addons()->create($addonData);
        }

        // Reduce available seats
        $schedule->decrement('available_seat', count($request->participants));

        return redirect()->route('checkout.payment', $booking->invoice_no);
    }

    public function payment(Request $request, $invoiceNo)
    {
        $booking = \App\Models\Booking::where('invoice_no', $invoiceNo)
                    ->where('user_id', auth()->id())
                    ->where('payment_status', 'pending')
                    ->with(['schedule.tour'])
                    ->firstOrFail();

        $settings = AppSetting::first();

        return view('checkout.payment', compact('booking', 'settings'));
    }

    public function paymentStore(Request $request, $invoiceNo)
    {
        $request->validate([
            'proof_of_payment' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $booking = \App\Models\Booking::where('invoice_no', $invoiceNo)
                    ->where('user_id', auth()->id())
                    ->where('payment_status', 'pending')
                    ->firstOrFail();

        if ($request->hasFile('proof_of_payment')) {
            $path = $request->file('proof_of_payment')->store('payments', 'public');
            
            $booking->update([
                'proof_of_payment' => $path,
                'payment_date' => now(),
            ]);

            return redirect()->route('checkout.success', $booking->invoice_no)->with('success', 'Bukti pembayaran berhasil diunggah.');
        }

        return back()->with('error', 'Gagal mengunggah bukti pembayaran.');
    }

    public function success(Request $request, $invoiceNo)
    {
        $booking = \App\Models\Booking::where('invoice_no', $invoiceNo)
                    ->where('user_id', auth()->id())
                    ->with(['schedule.tour', 'participants', 'addons.addon'])
                    ->firstOrFail();

        return view('checkout.success', compact('booking'));
    }

    // AJAX endpoint for voucher validation
    public function validateVoucher(Request $request)
    {
        $voucher = Voucher::where('code', $request->code)
            ->where('is_active', true)
            ->where('valid_until', '>=', now())
            ->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Kode voucher tidak valid atau sudah kadaluarsa.']);
        }

        return response()->json([
            'valid' => true,
            'discount_type' => $voucher->discount_type,
            'discount_value' => $voucher->discount_value,
            'maximum_discount' => $voucher->maximum_discount,
            'minimum_transaction' => $voucher->minimum_transaction,
            'message' => 'Voucher berhasil diterapkan!',
        ]);
    }
}
