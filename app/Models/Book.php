<?php

namespace App\Models;

use App\Models\Author;
use App\Models\Borrowing;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;
    protected $fillable = [
        'title',
        'isbn',
        'description',
        'published_at',
        'genre',
        'author_id',
        'total_copies',
        'available_copies',
        'cover_image',
        'price',
        'status'
    ];

    //function to define relationship with author
    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    public function borrwings()
    {
        return $this->hasMany(Borrowing::class);
    }
    public function isAvailable()
    {
        return $this->available_copies > 0;
    }

    //Decrease available copies when a book is borrowed
    public function borrow()
    {
        if ($this->available_copies > 0) {
            $this->decrement('available_copies');
        }
    }


    //Increase available copies when a book is returned
    public function returnBook()
    {
        $this->increment('available_copies');
    }
}
