<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
{
    $rooms = Room::orderBy('room_number')->get();
    return view('room.index', compact('rooms'));
}

    public function create(){
        // $rooms= 
        return view('room.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'room_type' => 'required',
        'total_room' => 'required|integer|min:1',
        'price_weekday' => 'required|numeric',
        'price_weekend' => 'required|numeric',
    ]);

    $prefix = $request->prefix ?? '';   // boleh kosong
    $total = $request->total_room;

    for ($i = 1; $i <= $total; $i++) {

        // contoh: prefix 1 → 101,102,103
        $roomNumber = $prefix . str_pad($i, 2, '0', STR_PAD_LEFT);

        Room::create([
            'room_type' => $request->room_type,
            'room_number' => $roomNumber,
            'price_weekday' => $request->price_weekday,
            'price_weekend' => $request->price_weekend,
        ]);
    }

    return redirect()->route('room.index')->with('success', 'Room berhasil dibuat otomatis');
}

    public function edit(Room $room){
        return view('room.edit', compact('room'));
    }

    public function update(Request $request, Room $room){
        $request->validate([
            'room_type' => 'required',
            'price_weekday' => 'required|numeric',
            'price_weekend' => 'required|numeric',
        ]);

        $room->update($request->all());
        return redirect()->route('room.index')->with('success', 'Room berhasil diperbarui');
    }

    public function destroy(Room $room){
        $room->delete();
        return redirect()->route('room.index')->with('success', 'Room berhasil dihapus');
    }

}
