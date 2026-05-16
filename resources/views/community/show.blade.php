@extends('layouts.app')

@section('title', $post->title . ' - NextPakistan')

@section('content')
<div class="max-w-3xl mx-auto">
    @if(session('status'))
        <div class="mb-4 p-4 bg-green-50 text-green-700 border border-green-200 rounded-lg">
            {{ session('status') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <h1 class="text-2xl font-bold text-gray-900">{{ $post->title }}</h1>
                <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $post->type == 'Problem' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                    {{ $post->type }}
                </span>
            </div>
            
            @if($post->image_path)
                <div class="mb-6">
                    <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="w-full rounded-lg shadow-sm">
                </div>
            @endif

            <div class="prose max-w-none text-gray-800 mb-6">
                {{ $post->body }}
            </div>

            <div class="flex justify-between items-center text-sm text-gray-500 pt-4 border-t border-gray-100">
                <span>Posted by {{ $post->user->name }} &bullet; {{ $post->created_at->format('M d, Y') }}</span>
                
                @if(Auth::check() && (Auth::user()->id === $post->user_id || Auth::user()->role === 'admin'))
                    <form action="{{ route('community.destroy', $post) }}" method="POST" onsubmit="return confirm('Delete this post?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Delete Post</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Comments Section -->
    <div id="comments" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Comments ({{ $post->comments->count() }})</h3>

        @if($post->comments->isEmpty())
            <p class="text-gray-500 italic mb-6">No comments yet.</p>
        @else
            <div class="space-y-6 mb-8">
                @foreach($post->comments as $comment)
                    <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                        <div class="flex justify-between mb-2">
                             <span class="font-semibold text-gray-800">{{ $comment->user->name }}</span>
                             <span class="text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-gray-700 text-sm">{{ $comment->body }}</p>
                        
                        @if(Auth::check() && (Auth::user()->id === $comment->user_id || Auth::user()->role === 'admin'))
                             <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="mt-1 text-right">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs text-red-400 hover:text-red-600">Delete</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('comments.store', $post) }}" method="POST" class="mt-6">
            @csrf
            <div class="mb-2">
                <label for="body" class="sr-only">Add a comment</label>
                <textarea name="body" id="body" rows="3" required placeholder="Add your comment..."
                    class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm @error('body') border-red-500 @enderror"></textarea>
                @error('body')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div class="text-right">
                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded text-sm hover:bg-indigo-700">Post Comment</button>
            </div>
        </form>
    </div>
</div>
@endsection
