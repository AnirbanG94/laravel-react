<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\City;
use App\Models\State;

class CityController extends Controller
{
    public function index()
    {
        $states = State::all();
        return view('city.index', compact('states'));
    }

    public function create(Request $request)
    {

        $country = new City();

        $country->name = $request->name;
        $country->state_id = $request->state_id;

        $country->save();

        return redirect('/cities');
    }
}
