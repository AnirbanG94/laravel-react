<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    
    public function index()
    {
        return response()->json(Todo::all());
    }

    
    public function store(Request $request)
    {
        $todo = Todo::create($request->only('title'));
        return response()->json($todo, 201);
    }

    
    public function update(Request $request, $id)
    {
        $todo = Todo::findOrFail($id);
        $todo->update($request->only('title', 'completed'));
        return response()->json($todo);
    }

    
    public function destroy($id)
    {
        Todo::destroy($id);
        return response()->json(['message' => 'Todo deleted']);
    }
}


