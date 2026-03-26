<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Friend Connect Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navigation Bar -->

    <nav class="bg-blue-500 text-white px-6 py-4 flex justify-between items-center shadow mb-6">
        <div class="flex items-center gap-3">
            <span class = "text-xl font-bold">Friend Connect</span>
        </div>
        <div class = "flex items-center gap-4 text-sm">
            <span>Welcome, {{ auth()->user()->name ?? "Ankit Singh"}}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-white text-blue-500 px-3 py-1 rounded font-medium hover:bg-grey-100">
                    Logout  
                </button>
            </form>
        </div>
    </nav>

    <div class="max-w-6xl mx-auto p-6 grid-cols-1 md:grid-cols-3 gap-6 mt-4">
    <!--friend request -->

        <div class="bg-white rounded-xl shadow p-5">

            <h2 class="text-blue-700 font-bold text-lg border-b pb-2 mb-4 px-2 py-0.5 rounded-full">
                Friend Requests
            </h2>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif
            
            @forelse ($friendRequests as $req)
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                            {{ strtoupper(substr($req->sender->name, 0, 1)) }}
                        </div>
                        <span class="font-medium">{{ $req->sender->name }}</span>
                    </div>
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('friend.accept', $req->id) }}">
                            @csrf
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded font-medium hover:bg-green-600 transition duration-200">
                                Accept
                            </button>
                        </form>
                        <form method="POST" action="{{ route('friend.reject', $req->id) }}">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded font-medium hover:bg-red-600 transition duration-200">
                                Reject
                            </button>
                        </form> 
                        </div>
                        </div>
            @empty
                <p class="text-gray-500">No friend requests at the moment.</p> 
            @endforelse

        </div>

    <!-- Your friends  -->

        <div class="bg-white rounded-xl shadow p-5">
            <h2 class="text-blue-700 font-bold text-lg border-b pb-2 mb-4 px-2 py-0.5 rounded-full">
                Your Friends
            </h2>
            @forelse ($friends as $friend)
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                            {{ strtoupper(substr($friend->name, 0, 1)) }}
                        </div>
                        <span class="font-medium">{{ $friend->name }}</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('friend.unfriend', $friend->id) }}">
                    @csrf
                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded font-medium hover:bg-red-600 transition duration-200">
                        Unfriend
                    </button>
                </form> 
            @empty
                <p class="text-gray-500">You have no friends yet.</p>
            @endforelse
        </div>
    </div>


    <!-- sendFrindRequest -->

    <div class="max-w-6xl mx-auto p-6 grid-cols-1 md:grid-cols-3 gap-6 mt-4">
        <div class="bg-white rounded-xl shadow p-5">
            <h2 class="text-blue-700 font-bold text-lg border-b pb-2 mb-4 px-2 py-0.5 rounded-full">
                Send Friend Request 
            </h2>
            @forelse ($users as $user)
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-gray-300 rounded-full flex items-center justify-center text-gray-600 font-bold">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                        <span class="font-medium">{{ $user->name }}</span>
                    </div>
                    <form method="POST" action="{{ route('friend.send', $user->id) }}">
                        @csrf
                        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded font-medium hover:bg-blue-600 transition duration-200">
                            Send Request
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-gray-500">No users available to send friend requests.</p>
            @endforelse
        </div>
    </div>
