<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    protected $fillable = [
        'title',
        'author',
        'published_year'
    ];

    // ✅ A book has many chapters
    public function chapters()
    {
        return $this->hasMany(Chapters::class, 'book_id');
    }
}
