<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\FriendRequest;
use App\Models\Friendship; 
use Illuminate\Support\Facades\DB;
class FriendController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();
        $friendRequests = $user->receivedRequests;
        $friends = $user->Friends;
        $users = User::where('id', '!=', $user->id)->get();
        return view('dashboard', compact('friendRequests', 'friends', 'users'));
    }

    public function sendRequest($id)
    {

        $user = auth()->user();
        $existingRequest = FriendRequest::where(function ($query) use ($user, $id) {
            $query->where('sender_id', $user->id)
                    ->where('receiver_id', $id);
        })->orWhere(function ($query) use ($user, $id) {
            $query->where('sender_id', $id)
                    ->where('receiver_id', $user->id);
        })->first();

        if ($existingRequest) {
            return back()->withErrors(['error' => 'Friend request already exists!']);
        }

        $existingFriendship = Friendship::where(function ($query) use ($user, $id) {
            $query->where('user_id', $user->id)
                    ->where('friend_id', $id);
        })->orWhere(function ($query) use ($user, $id) {
            $query->where('user_id', $id)
                    ->where('friend_id', $user->id);
        })->first();

        if ($existingFriendship) {
            return back()->withErrors(['error' => 'You are already friends!']);
        }

        DB::beginTransaction();
        try {  
            $friendRequest = FriendRequest::create([
                'sender_id' => $user->id,
                'receiver_id' => $id,
                'status' => 'pending',
            ]);
            if($friendRequest) {
                DB::commit();
                return back()->with('success', 'Friend request sent!');
            } else {
                DB::rollBack();
                return back()->withErrors(['error' => 'Failed to send friend request!']);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'An error occurred while sending the friend request.']);
        }

    }

    public function accept($id)
    {

        $user = auth()->user();
        $friendRequest = FriendRequest::where('sender_id', $id)
            ->where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($friendRequest) {
            $friendRequest->update(['status' => 'accepted']);
            Friendship::create([
                'user_id' => $user->id,
                'friend_id' => $id,
            ]);
            return back()->with('success', 'Friend request accepted!');
        }
        return back()->withErrors(['error' => 'Friend request not found!']);
    }

    public function reject($id)
    {
        $user = auth()->user();
        $friendRequest = FriendRequest::where('sender_id', $id)
            ->where('receiver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($friendRequest) {
            $friendRequest->update(['status' => 'rejected']);
            return back()->with('success', 'Friend request rejected!');
        }
        return back()->withErrors(['error' => 'Friend request not found!']);
    }

    public function unfriend($id)
    {
        $user = auth()->user();
        $friendship = Friendship::where(function ($query) use ($user, $id) {
            $query->where('user_id', $user->id)
                    ->where('friend_id', $id);
        })->orWhere(function ($query) use ($user, $id) {
            $query->where('user_id', $id)
                    ->where('friend_id', $user->id);
        })->first();

        if ($friendship) {
            $friendship->delete();
            return back()->with('success', 'Unfriended successfully!');
        }
        return back()->withErrors(['error' => 'Friendship not found!']);
    }

        
    
}
