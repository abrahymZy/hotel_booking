<?php

namespace App\Http\Controllers;

use App\Models\clints;
use Illuminate\Http\Request;

class ClintsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $clint = clints::all();
        return view("F_Clints.index", ['clint' => $clint]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view("F_Clints.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate(
            [
                "name_clint" => "string|required",
                "phone_clint" => "string|required",
                "count_clint" => "string|required",
                "type_pay" => "string|required",
                ]
            );
        clints::create($validate);
        return redirect()->route("C_Clints.index")->with("success", "");


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $clint = clints::find($id);
        return view("C_Clints.show", ["clint" => $clint]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //

        $clint = clints::find($id);
        return view("C_Clints.edit", ["clint" => $clint]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
       $validate = $request->validate(
            [
                "name_clint" => "string|required",
                "phone_clint" => "string|required",
                "count_clint" => "string|required",
                "type_pay" => "string|required",
                ]
            );
        $room = clints::find($id);
        $room->update($validate);
        return redirect()->route("C_Clints.index");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
       $clint= clints::find($id)->delete();
        return redirect()->route("C_Clints.index");
    }
}