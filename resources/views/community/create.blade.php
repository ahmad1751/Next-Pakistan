@extends('layouts.app')

@section('title', 'Create Post - NextPakistan')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 border border-gray-200 rounded-lg shadow-sm">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Start a Discussion</h2>

    <form method="POST" action="{{ route('community.store') }}">
        @csrf

        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
            <input type="text" name="title" id="title" required placeholder="What's on your mind?"
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
        </div>

        <div class="mb-4">
            <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
            <select name="type" id="type" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                <option value="Discussion">General Discussion</option>
                <option value="Problem">Real-world Problem</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="body" class="block text-sm font-medium text-gray-700">Content</label>
            <textarea name="body" id="body" rows="6" required placeholder="Describe your topic or problem..."
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('community.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Cancel</a>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 shadow-sm">Post</button>
        </div>
    </form>
</div>
@endsection
