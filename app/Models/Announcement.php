<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title',
        'body',
        'club_id'
    ];

    public function club()
    {
        return $this->belongsTo(\App\Models\Club::class);
    }
}
