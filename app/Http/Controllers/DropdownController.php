<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Country,City,State};
class DropdownController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['countries']=Country::get(['name','id']);
        return view('welcome',$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    
    public function fetchState(Request $request)
    {
        $data['states']=State::where('country_id',$request->country_id)->get(['name','id']);
        return response()->json($data);
    }

    public function fetchCity(Request $request)
    {
        $data['cities']=City::where('state_id',$request->state_id)->get(['name','id']);
        return response()->json($data);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
