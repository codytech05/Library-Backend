<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IssueBook extends Model
{
    protected $table = 'issue_books';

    protected $fillable = [
        'ISSUE_ID',
        'BOOK_ID'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'BOOK_ID', 'id');
    }

    public function issue()
    {
        return $this->belongsTo(Issue::class, 'ISSUE_ID', 'id');
    }
}
