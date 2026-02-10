@extends('layouts.app')

@section('title', 'Events & Ads - NextPakistan')

@section('content')
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-xl font-bold text-gray-800">Events & Opportunities</h2>
    </div>

    <div class="p-6">
        @if($ads->isEmpty())
            <p class="text-gray-500 italic">No active events or ads at the moment.</p>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($ads as $ad)
                    <div class="border rounded-lg overflow-hidden hover:shadow-lg transition">
                        <img src="{{ $ad->image_path }}" alt="{{ $ad->title }}" class="w-full h-40 object-cover bg-gray-200">
                        <div class="p-4">
                            <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-indigo-100 text-indigo-800 mb-2">
                                {{ $ad->category }}
                            </span>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $ad->title }}</h3>
                            <p class="text-sm text-gray-600 mb-4 line-clamp-3">{{ $ad->description }}</p>
                            
                            <a href="{{ $ad->link }}" target="_blank" class="block text-center bg-gray-800 text-white py-2 rounded hover:bg-gray-700 transition">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
