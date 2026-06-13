<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'item_name',
        'rating',
        'body',
    ];

    // A review belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
