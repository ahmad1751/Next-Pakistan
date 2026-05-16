@extends('layouts.app')

@section('title', 'Create Advertisement - NextPakistan')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 border border-gray-200 rounded-lg shadow-sm">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Post New Advertisement (Teacher)</h2>

    <form method="POST" action="{{ route('teacher.ads.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="title" class="block text-sm font-medium text-gray-700">Ad Title</label>
            <input type="text" name="title" id="title" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea name="description" id="description" rows="4" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
        </div>

        <div class="mb-4">
            <label for="category" class="block text-sm font-medium text-gray-700">Category</label>
            <select name="category" id="category" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
                <option value="Event">AI Event</option>
                <option value="Workshop">Workshop</option>
                <option value="Conference">Conference</option>
                <option value="Job">Job/Internship</option>
                <option value="Education">Education/Course</option>
            </select>
        </div>

        <div class="mb-4">
            <label for="link" class="block text-sm font-medium text-gray-700">External Link</label>
            <input type="url" name="link" id="link" placeholder="https://example.com/event" required
                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Poster Image</label>
            <input type="file" name="image" accept="image/*" class="mt-1 block w-full">
            <p class="text-xs text-gray-500 mt-2">File upload will be stored and served from `storage/` (public disk).</p>
        </div>

        <div class="flex items-center justify-end mt-4">
            <a href="{{ route('teacher.ads.index') }}" class="text-gray-600 hover:text-gray-900 mr-4">Cancel</a>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 shadow-sm">Post Advertisement</button>
        </div>
    </form>
</div>
@endsection
