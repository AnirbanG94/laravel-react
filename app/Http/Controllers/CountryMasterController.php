<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CountryMaster;

class CountryMasterController extends Controller
{
    public function index(){
        return view('countries.index');
    }

    public function create(Request $request){
       
        $country = new CountryMaster();

        $country->country_name = $request->country_name;
        $country->country_code = $request->country_code;

        $country->save();
    }
}
