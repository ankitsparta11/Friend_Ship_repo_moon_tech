<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Friendship extends Model
{
    protected $table = 'friendships';
    //
    protected $fillable = [
        'user_id',
        'friend_id',
    ];

    public function friend()
    {
        return $this->belongsTo(User::class, 'friend_id');
    }
}
