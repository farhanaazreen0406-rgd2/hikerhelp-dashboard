<?php

namespace App\Http\Controllers;

use App\Models\Trail;
use Illuminate\Http\Request;

class TrailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trails = \App\Models\Trail::all();

    return view('trails.index', compact('trails'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    return view('trails.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    $validated = $request->validate([
        'name' => 'required',
        'district' => 'required',
        'difficulty' => 'required',
        'length_km' => 'required|numeric',
        'elevation_gain' => 'required|integer',
        'risk_factors' => 'nullable',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    \App\Models\Trail::create($validated);

    return redirect()
        ->route('trails.index')
        ->with('success', 'Trail added successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Trail $trail)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trail $trail)
    {
    return view('trails.edit', compact('trail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Trail $trail)
    {
    $validated = $request->validate([
        'name' => 'required',
        'district' => 'required',
        'difficulty' => 'required',
        'length_km' => 'required|numeric',
        'elevation_gain' => 'required|integer',
        'risk_factors' => 'nullable',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);

    $trail->update($validated);

    return redirect()
        ->route('trails.index')
        ->with('success', 'Trail updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy(Trail $trail)
{
    $trail->delete();

    return redirect()
        ->route('trails.index')
        ->with('success', 'Trail deleted successfully.');
}
}
