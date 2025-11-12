<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CountryMaster;
use App\Models\State;
use App\Models\City;

class LocationController extends Controller
{
    // Show view
    public function index()
    {
        $countries = CountryMaster::all();
        // dd($countries);
        return view('locations.index', compact('countries'));
    }

    // Fetch States based on Country
    public function getStates($country_id)
    {
        $states = State::where('country_id', $country_id)->get();
        return response()->json($states);
    }

    // Fetch Cities based on State
    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get();
        return response()->json($cities);
    }

    // Store City (Example CRUD)
    public function storeCity(Request $request)
    {
        $request->validate([
            'state_id' => 'required',
            'name' => 'required'
        ]);

        $city = City::create($request->only(['state_id', 'name']));
        return response()->json(['success' => true, 'city' => $city]);
    }

    // Delete City
    public function deleteCity($id)
    {
        City::destroy($id);
        return response()->json(['success' => true]);
    }

    // Update City
    public function updateCity(Request $request, $id)
    {
        $city = City::find($id);
        $city->update($request->only(['name']));
        return response()->json(['success' => true]);
    }

    // Fetch all cities (for display)
    public function fetchCities()
    {
        $cities = City::with('state.country')->get();
        return response()->json($cities);
    }
}
