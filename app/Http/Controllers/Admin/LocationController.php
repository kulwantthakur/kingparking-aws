<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocationController extends Controller
{
    public function index()
    {
        $data = Location::with('airport')->orderBy('name')->get();
        $data = $data->sortBy('api_location');

        return view('admin.locations.index', compact('data'));
    }

    public function create()
    {
        return view('admin.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:locations,email',
        ]);
    
        try {
            Location::create($request->all());

            session()->flash('success', 'Location created successfully.');
            return redirect()->route('admin.locations.index');
        
        } catch (\Exception $e) {      
            session()->flash('error', 'Error: ' . $e->getMessage());
            return back();
        
        }
    }

    public function edit(Location $location)
    {
        $data['location'] = $location;
        $data['airports'] = Airport::orderBy('name')->get();

        return view('admin.locations.edit', $data);
    }

    public function update(Location $location, Request $request)
    {
        $rules = [
            'airport_id' => ['nullable', 'exists:airports,id'],
            'price' => ['nullable', 'numeric'],
            'email' => ['required', 'email'],
        ];
        if ($request->email !== $location->email) {
            $rules['email'][] = Rule::unique('locations', 'email')->ignore($location->id);
        }
    
        $validated = $request->validate($rules);
    
        try {
            $location->update($validated);
    
            session()->flash('success', 'Location updated successfully.');
            return redirect()->route('admin.locations.index');
        } catch (\Exception $e) {
            session()->flash('error', 'Error: ' . $e->getMessage());
            return back()->withErrors($e->getMessage());
        }
    }

    public function updateSoldOut(Request $request, $id)
    {
        $loc = Location::where('id', $id)->first();
        if ($loc) {
            $loc->sold_out = ($loc->sold_out == 1 ? 0 : 1);
            $loc->save();
        }

        return back();
    }
}
