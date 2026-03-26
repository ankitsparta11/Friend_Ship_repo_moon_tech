<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\FriendRequest;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function receivedRequests()
    {
        return $this->hasMany(FriendRequest::class, 'receiver_id')
        ->where('status', 'pending')
        ->with('sender');
    }

    public function Friends()
    {
        return $this->hasMany(Friendship::class, 'user_id')->with('friend');
    }

    public function sentRequests()
    {
        return $this->hasMany(FriendRequest::class, 'sender_id')
        ->where('status', 'pending')
        ->with('receiver');
    }

    public $userLoginvalidationRules = [
        'email' => 'required|email|exists:users,email',
        'password' => 'required|string',
    ];
}
