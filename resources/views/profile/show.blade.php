@extends('layouts.app')

@section('title', $user->name . ' - Profile')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Profile Header -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        @if($user->cover_photo_path)
            <img src="{{ $user->cover_photo_url }}" alt="Cover Photo" class="w-full h-32 object-cover">
        @else
            <div class="bg-emerald-500 h-32"></div>
        @endif
        <div class="px-6 pb-6">
            <div class="relative flex justify-between items-end -mt-12 mb-4">
                <div class="w-24 h-24 bg-white rounded-full p-1 shadow-lg">
                    <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full h-full rounded-full object-cover">
                </div>
                
                @if(auth()->id() !== $user->id && auth()->user()->role !== 'admin' && $user->role !== 'admin')
                    <div>
                        @if($isFriend)
                            <button class="bg-emerald-600 text-white px-4 py-2 rounded shadow font-medium text-sm cursor-default">
                                Friends
                            </button>
                        @elseif($friendRequestSent)
                            <button class="bg-gray-400 text-white px-4 py-2 rounded shadow font-medium text-sm cursor-default">
                                Request Sent
                            </button>
                        @elseif($friendRequestReceived)
                            <div class="flex space-x-2">
                                <form action="{{ route('friends.accept', $friendship->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded shadow hover:bg-emerald-700 font-medium text-sm">
                                        Accept
                                    </button>
                                </form>
                                <form action="{{ route('friends.reject', $friendship->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded shadow hover:bg-red-600 font-medium text-sm">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        @else
                            <form action="{{ route('friends.add', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded shadow hover:bg-emerald-700 font-medium text-sm">
                                    Add Friend
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                   <a href="{{ route('profile.edit') }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded shadow hover:bg-gray-200 font-medium text-sm">
                        Edit Profile
                   </a>
                @endif
            </div>
            
            <h1 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h1>
            <p class="text-gray-600">{{ $user->email }}</p>
            @if($user->bio)
                <p class="mt-4 text-gray-700 max-w-2xl">{{ $user->bio }}</p>
            @endif
            
            <div class="mt-6 flex space-x-6 text-sm text-gray-500 border-t pt-4">
                <div><span class="font-bold text-gray-900">{{ $posts->count() }}</span> Posts</div>
                <div><span class="font-bold text-gray-900">{{ $user->friends_count }}</span> Friends</div>
            </div>
        </div>
    </div>

    <!-- User Posts -->
    <div class="space-y-6">
        <h3 class="text-xl font-bold text-gray-800">Recent Activity</h3>
        @if($posts->isEmpty())
             <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                {{ $user->name }} hasn't posted anything yet.
             </div>
        @else
            @foreach($posts as $post)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start">
                     <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->type == 'Problem' ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800' }}">
                        {{ $post->type }}
                     </span>
                     <span class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</span>
                </div>
                <a href="{{ route('community.show', $post) }}" class="block mt-2">
                    <h3 class="text-lg font-bold text-gray-900 hover:text-emerald-600">{{ $post->title }}</h3>
                    <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $post->body }}</p>
                </a>
                <div class="mt-3 text-xs text-gray-500 flex items-center space-x-4">
                     <div class="flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        <span>{{ $post->likes_count }}</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        <span>{{ $post->comments_count }} comments</span>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
