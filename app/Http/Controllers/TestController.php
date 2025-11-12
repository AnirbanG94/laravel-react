<?php



namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TestData;

class TestController extends Controller
{
    public function create()
    {
        $test = TestData::all();
        // dd($test);
        return view('create',compact('test'));
    }

    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ]);

        // Save data
        TestData::create([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // Redirect with success message
        return redirect()->back()->with('success', 'User added successfully!');
    }
}

