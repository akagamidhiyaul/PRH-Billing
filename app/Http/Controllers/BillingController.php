<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\Booking;
use Carbon\Carbon;

class BillingController extends Controller
{
    public function create()
    {
        $rooms = Room::all();
        return view('billing.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        // 1️⃣ VALIDASI
        $request->validate([
            'cashier_name' => 'required|string',
            'room_id' => 'required|exists:rooms,id',
            'qty' => 'required|numeric|min:1',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'discount_percent' => 'required|numeric|min:0|max:100',
        ]);

        // 2️⃣ AMBIL DATA KAMAR
        $room = Room::findOrFail($request->room_id);

        // 3️⃣ HITUNG HARGA (weekday / weekend)
        $start = Carbon::parse($request->check_in);
        $end   = Carbon::parse($request->check_out);

        $subtotal = 0;

        for ($date = $start->copy(); $date->lt($end); $date->addDay()) {
            if (in_array($date->dayOfWeek, [Carbon::FRIDAY, Carbon::SATURDAY])) {
                $subtotal += $room->price_weekend;
            } else {
                $subtotal += $room->price_weekday;
            }
        }

        $nights = $start->diffInDays($end);

        // 4️⃣ DISKON (PERSEN)
        $discountAmount = ($subtotal * $request->discount_percent) / 100;

        // 5️⃣ PAJAK 21%
        $tax = ($subtotal - $discountAmount) * 0.21;

        // 6️⃣ TOTAL AKHIR
        $total = ($subtotal - $discountAmount) + $tax;

        // 7️⃣ SIMPAN KE DATABASE
        $booking = Booking::create([
            'cashier_name'       => $request->cashier_name,
            'room_type'          => $room->room_type,
            'room_number'        => $room->room_number,
            'check_in'           => $request->check_in,
            'check_out'          => $request->check_out,
            'nights'             => $nights,
            'subtotal'           => $subtotal,
            'discount_percent'   => $request->discount_percent,
            'discount_amount'    => $discountAmount,
            'tax'                => $tax,
            'total'              => $total,
        ]);

        return redirect()->route('billing.print', $booking->id);
    }

    public function print($id)
    {
        $booking = Booking::findOrFail($id);
        return view('billing.print', compact('booking'));
    }

    public function preview($id)
{
    $bill = Bill::with('room')->findOrFail($id);
    return view('billing.preview', compact('bill'));
}


public function calculateTotal(Request $request)
{
    $room = Room::find($request->room_id);

    if (!$room) {
        return response()->json(['error' => 'Room tidak ditemukan']);
    }

    $checkIn = Carbon::parse($request->check_in);
    $checkOut = Carbon::parse($request->check_out);

    $nights = $checkIn->diffInDays($checkOut);
    if ($nights <= 0) $nights = 1;

    $pricePerNight = $room->price;
    $subtotal = $pricePerNight * $nights;

    $discount = ($request->discount_percent / 100) * $subtotal;
    $afterDiscount = $subtotal - $discount;

    $tax = 0.21 * $afterDiscount;
    $total = $afterDiscount + $tax;

    return response()->json([
        'nights' => $nights,
        'price_per_night' => $pricePerNight,
        'subtotal' => number_format($subtotal),
        'discount' => number_format($discount),
        'tax' => number_format($tax),
        'total' => number_format($total),
    ]);
}

}
