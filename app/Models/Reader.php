<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reader extends Model
{
    protected $table = 'readers';

    protected $fillable = [
        'READER_NAME',
        'READER_MOBILE_NO',
        'ADDRESS'
    ];

    public function issue()
    {
        return $this->hasOne(Issue::class, 'READER_ID', 'id');
    }
}
