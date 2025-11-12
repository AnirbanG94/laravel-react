<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Booklet;

class BookletController extends Controller
{

    public function view()
    {
        return view('ajax-crud');
    }
    public function index()
    {
        return response()->json(Booklet::all());
    }
    public function store(Request $request)
    {
        $booklet = new Booklet();
        $booklet->title = $request->title;
        $booklet->author = $request->author;
        $booklet->publication_date = $request->publication_date;
        $booklet->no_of_pages = $request->no_of_pages;
        $booklet->topic = $request->topic;
        $booklet->description = $request->description;

        $booklet->save();

        return response()->json(['success' => true, 'booklet' => $booklet]);
    }
}
