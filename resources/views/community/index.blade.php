@extends('layouts.app')

@section('title', 'Community - NextPakistan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Community Discussion</h2>
        <a href="{{ route('community.create') }}" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Create Post</a>
    </div>

    @if(session('status'))
        <div class="p-4 bg-green-50 text-green-700 border-b border-green-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="p-6">
        @if($posts->isEmpty())
            <p class="text-gray-500 italic">No discussions yet. Be the first to start one!</p>
        @else
            <div class="space-y-4">
                @foreach($posts as $post)
                    <div class="border p-4 rounded-lg hover:bg-gray-50 transition">
                        <div class="flex justify-between items-start">
                             <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->type == 'Problem' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $post->type }}
                             </span>
                        </div>
                        <a href="{{ route('community.show', $post) }}" class="block mt-2">
                            <h3 class="text-lg font-bold text-gray-900 hover:text-indigo-600">{{ $post->title }}</h3>
                            @if($post->image_path)
                                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="mt-2 w-full h-48 object-cover rounded-lg">
                            @endif
                            <p class="mt-1 text-sm text-gray-600 line-clamp-2">{{ $post->body }}</p>
                        </a>
                        
                        <div class="mt-3 flex justify-between items-center text-xs text-gray-500">
                            <div class="flex items-center space-x-4">
                                <span>By <a href="{{ route('profile.show', $post->user) }}" class="text-indigo-600 hover:underline">{{ $post->user->name }}</a></span>
                                <span>{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="flex items-center space-x-4">
                                <div class="flex items-center space-x-1">
                                    <form action="{{ route('likes.toggle', $post) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="flex items-center space-x-1 {{ $post->isLikedBy(auth()->user()) ? 'text-red-500' : 'text-gray-400' }}">
                                            <svg class="w-4 h-4" fill="{{ $post->isLikedBy(auth()->user()) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                            <span>{{ $post->likes_count }}</span>
                                        </button>
                                    </form>
                                </div>
                                <a href="{{ route('community.show', $post) }}#comments" class="flex items-center space-x-1 hover:text-indigo-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                                    <span>{{ $post->comments_count }} comments</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
