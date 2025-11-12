<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapters extends Model
{
    protected $fillable = [
        'book_id',
        'chapter_title',
        'chapter_number',
        'content'
    ];

    // ✅ Each chapter belongs to one book
    public function book()
    {
        return $this->belongsTo(Books::class, 'book_id');
    }
}

