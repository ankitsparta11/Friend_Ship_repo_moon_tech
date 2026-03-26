<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class FriendRequest extends Model
{
    protected $table = 'friend_requests';
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'status',
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public $requestValidationRules = [
        'sender_id' => 'required|exists:users,id',
        'receiver_id' => 'required|exists:users,id|different:sender_id',
        'status' => 'required|in:pending,accepted,rejected',
    ];

}
