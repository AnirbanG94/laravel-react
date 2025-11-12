<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\Chapters;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function store(Request $request)
    {
        // 1️⃣ Create a book
        $book = Books::create([
            'title' => 'The Laravel Journey',
            'author' => 'Anirban Ghosh',
            'published_year' => 2025
        ]);

        // 2️⃣ Add chapters
        $chapters = [
            ['chapter_title' => 'Getting Started', 'chapter_number' => 1],
            ['chapter_title' => 'Eloquent Relationships', 'chapter_number' => 2],
            ['chapter_title' => 'Middleware and Routes', 'chapter_number' => 3],
        ];

        foreach ($chapters as $ch) {
            $book->chapters()->create($ch);
        }

        return response()->json([
            'message' => 'Book created successfully',
            'book' => $book->load('chapters')
        ]);
    }

    public function index()
    {
        // Get all books with their chapters
        $books = Books::with('chapters')->get();
        return response()->json($books);
    }
}
