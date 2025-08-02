<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['user_id', 'rating', 'comment', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // get username dari table user 
    public function getUsernameAttribute()
    {
        return $this->user->username ?? null;
    }
}
