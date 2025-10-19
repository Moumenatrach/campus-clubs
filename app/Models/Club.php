<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    protected $fillable = [
        'name',
        'description',
        'img',
        'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }


    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function members()
    {
        return $this->belongsToMany(\App\Models\User::class, 'club_user')->withTimestamps();
    }
}
