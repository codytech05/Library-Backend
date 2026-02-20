<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'BOOK_NAME',
        'AUTHOR',
        'FRONT_IMAGE',
        'BACK_IMAGE'
    ];

    public function issueBooks()
    {
        return $this->hasMany(IssueBook::class, 'BOOK_ID', 'id');
    }
}
