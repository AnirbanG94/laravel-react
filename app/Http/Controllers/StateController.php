<?php

namespace App\Http\Controllers;

use App\Models\CountryMaster;
use Illuminate\Http\Request;
use App\Models\State;

class StateController extends Controller
{
     public function index(){
        $countries = CountryMaster::all();
        return view('states.index',compact('countries'));
    }

    public function create(Request $request){
       
        $state = new State();

        $state->name = $request->name;
        $state->country_id = $request->country_id;;
        

        $state->save();
        return redirect('/states');
    }
}
