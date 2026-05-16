@extends('layouts.app')

@section('title', 'My Friends - NextPakistan')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Friends</h2>

    @if(session('status'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
            {{ session('status') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Friends List -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 border-b pb-2">My Friends ({{ $friends->count() }})</h3>
            @if($friends->isEmpty())
                <p class="text-gray-500">You haven't added any friends yet.</p>
            @else
                <ul class="space-y-3">
                    @foreach($friends as $friend)
                        <li class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold">
                                    {{ substr($friend->name, 0, 1) }}
                                </div>
                                <a href="{{ route('profile.show', $friend) }}" class="font-medium hover:text-indigo-600">{{ $friend->name }}</a>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs text-gray-400">Friend</span>
                                <form action="{{ route('friends.destroy', $friend) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this friend?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold px-2 py-1 bg-red-50 rounded border border-red-200">Remove</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Friend Requests -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 border-b pb-2">Friend Requests ({{ $requests->count() }})</h3>
            @if($requests->isEmpty())
                <p class="text-gray-500">No pending friend requests.</p>
            @else
                <ul class="space-y-4">
                    @foreach($requests as $request)
                        <li class="flex items-center justify-between bg-gray-50 p-3 rounded">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center text-yellow-600 font-bold">
                                    {{ substr($request->sender->name, 0, 1) }}
                                </div>
                                <div>
                                    <a href="{{ route('profile.show', $request->sender) }}" class="font-medium text-sm hover:text-indigo-600">{{ $request->sender->name }}</a>
                                    <div class="text-xs text-gray-500">Sent {{ $request->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <form action="{{ route('friends.accept', $request) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-green-600 hover:text-green-800 text-xs font-semibold px-2 py-1 bg-green-50 rounded border border-green-200">Accept</button>
                                </form>
                                <form action="{{ route('friends.reject', $request) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-semibold px-2 py-1 bg-red-50 rounded border border-red-200">Reject</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- Sent Requests -->
    <div class="mt-6 bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4 border-b pb-2">Sent Friend Requests ({{ $sentRequests->count() }})</h3>
        @if($sentRequests->isEmpty())
            <p class="text-gray-500">No pending sent requests.</p>
        @else
            <ul class="space-y-4">
                @foreach($sentRequests as $request)
                    <li class="flex items-center justify-between bg-gray-50 p-3 rounded">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 font-bold">
                                {{ substr($request->receiver->name, 0, 1) }}
                            </div>
                            <div>
                                <a href="{{ route('profile.show', $request->receiver) }}" class="font-medium text-sm hover:text-indigo-600">{{ $request->receiver->name }}</a>
                                <div class="text-xs text-gray-500">Sent {{ $request->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                        <form action="{{ route('friends.destroy', $request->receiver) }}" method="POST" onsubmit="return confirm('Cancel this friend request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-gray-500 hover:text-red-600 text-xs font-semibold px-2 py-1 bg-white rounded border border-gray-200">Cancel Request</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</div>
@endsection
