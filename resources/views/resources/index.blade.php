@extends('layouts.app')

@section('title', 'Learning Resources - NextPakistan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Learning Resources</h2>
        @if(Auth::check() && in_array(Auth::user()->role, ['teacher', 'admin']))
            <a href="{{ route('teacher.resources.create') }}" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Share Resource</a>
        @endif
    </div>

    @if(session('status'))
        <div class="p-4 bg-green-50 text-green-700 border-b border-green-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="p-6">
        @if($resources->isEmpty())
            <p class="text-gray-500 italic">No resources shared yet.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($resources as $resource)
                    <div class="border rounded-lg p-5 hover:border-indigo-300 transition bg-indigo-50/30">
                        <div class="flex justify-between items-start mb-2">
                             <div class="flex space-x-2">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold bg-white border border-gray-200 text-gray-600">
                                    {{ $resource->type }} // {{ ucfirst($resource->difficulty) }}
                                </span>
                             </div>
                             @if(Auth::check() && (Auth::user()->id === $resource->user_id || Auth::user()->role === 'admin'))
                                <form action="{{ route('resources.destroy', $resource) }}" method="POST" onsubmit="return confirm('Delete?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700">X</button>
                                </form>
                            @endif
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $resource->title }}</h3>
                        
                        <a href="{{ $resource->link }}" target="_blank" class="inline-flex items-center text-indigo-600 hover:text-indigo-800 font-medium">
                            Visit Link 
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                        </a>
                        
                        <div class="mt-4 pt-4 border-t border-gray-100 flex justify-between items-center text-xs text-gray-500">
                            <span>Shared by {{ $resource->user->name }}</span>
                            <span>{{ $resource->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
