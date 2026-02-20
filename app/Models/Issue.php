<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issue extends Model
{
    protected $table = 'issues';

    protected $fillable = [
        'READER_ID',
        'ISSUED_AT'
    ];

    protected $casts = [
        'ISSUED_AT' => 'datetime', 
    ];

    public function reader()
    {
        return $this->belongsTo(Reader::class, 'READER_ID', 'id');
    }

    public function books()
    {
        return $this->hasMany(IssueBook::class, 'ISSUE_ID', 'id');
    }
}
