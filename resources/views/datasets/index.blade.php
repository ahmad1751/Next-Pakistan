@extends('layouts.app')

@section('title', 'Datasets - NextPakistan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Datasets</h2>
        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.datasets.create') }}" class="bg-indigo-600 text-white px-3 py-1 rounded text-sm hover:bg-indigo-700">Upload Dataset</a>
        @endif
    </div>

    @if(session('status'))
        <div class="p-4 bg-green-50 text-green-700 border-b border-green-200">
            {{ session('status') }}
        </div>
    @endif

    <div class="p-6">
        @if($datasets->isEmpty())
            <p class="text-gray-500 italic">No datasets available yet.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($datasets as $dataset)
                    <div class="border rounded-lg p-5 hover:shadow-lg transition">
                        <div class="flex justify-between items-start">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $dataset->category }}
                            </span>
                            @if(Auth::check() && (Auth::user()->role === 'admin' || Auth::id() === $dataset->user_id))
                                <form action="{{ route('datasets.destroy', $dataset) }}" method="POST" onsubmit="return confirm('Delete this dataset?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            @endif
                        </div>
                        <h3 class="mt-3 text-lg font-semibold text-gray-900">{{ $dataset->title }}</h3>
                        <p class="mt-1 text-sm text-gray-500 line-clamp-2">{{ $dataset->description }}</p>
                        
                        <div class="mt-4 flex justify-between items-center">
                            <span class="text-xs text-gray-400">By {{ $dataset->user->name }}</span>
                            <a href="{{ route('datasets.download', $dataset) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">Download</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
