<?php

namespace App\Http\Controllers;

use App\Models\rooms;
use Illuminate\Http\Request;
use Ramsey\Uuid\Type\Integer;

class RoomsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $room = rooms::all();
        return view("F_Rooms.index", ['room' => $room]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("F_Rooms.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate(
            [
                "type_room" => "string|required",
                "count_bed" => "string|required",
                "price_room" => "Integer|required",
                "status" => "string|required",
                ]
            );
            // echo"lll";
        rooms::create($validate);
        return redirect()->route("C_Rooms.index")->with("success", "");


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $room = rooms::find($id);
        return view("F_Rooms.show", ["room" => $room]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

        $room = rooms::find($id);
        return view("F_Rooms.edit", ["room" => $room]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $validate = $request->validate(
            [
                "type_room" => "string|required",
                "count_bed" => "string|required",
                "price_room" => "Integer|required",
                "status" => "string|required",
            ]
        );
        $room = rooms::find($id);
        $room->update($validate);
        return redirect()->route("C_Rooms.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
       $room= rooms::find($id)->delete();
        return redirect()->route("C_Rooms.index");
    }
}