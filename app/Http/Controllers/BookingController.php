<?php

namespace App\Http\Controllers;

use App\Models\booking;
use App\Models\clints;
use App\Models\rooms;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $booked = booking::all();
        // $booked = booking::with('clint')->get();
        return view('F_Booking.index', ['booked' => $booked]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clint = clints::all();
        $room = rooms::all();
        return view('F_Booking.create',['clint'=>$clint,'room'=>$room]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $valedate = $request->validate(
            [
                'id_clint' => 'required',
                'id_room' => 'required',
                "date_booking" => 'required',
            ]
        );

        $room = rooms::findOrFail($request->id_room);
        $room->update([
            'status'=>'محجوز'
        ]);

        booking::create($valedate);

        // $room = rooms::find($valedate["id_rZoom"]);
        // $room->update();

        return redirect()->route('C_booking.index')->with("success", "");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $booked = booking::find($id);
        return view('F_Booking.show', ['booked' => $booked]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $booked = booking::find($id);
        $clint = clints::all();
        $room = rooms::all();
        return view('F_Booking.edit', ['booked' => $booked,'clint'=>$clint,'room'=>$room]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $valedate = $request->validate(
            [
                'id_clint' => 'integer|required',
                'id_room' => 'integer|required',
                "date_booking" => 'date|required',
            ]
        );

        $booked = booking::find($id);
        $booked->update($valedate);
        return redirect()->route('C_booking.index')->with("success", "");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $room = booking::findOrFail($id);
        $room->rooms->update([
            'status'=>'فارغة'
        ]);

        booking::find($id)->delete();
        return redirect()->route('C_booking.index')->with("success", "");

       


    }
}
