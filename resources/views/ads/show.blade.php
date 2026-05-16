@extends('layouts.app')

@section('title', $advertisement->title . ' - NextPakistan')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-6">
        <a href="{{ route('ads.index') }}" class="text-green-600 hover:text-green-700 font-medium flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
            </svg>
            Back to Events
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        @if($advertisement->image_path && $advertisement->image_path !== 'https://via.placeholder.com/150')
            <div class="w-full h-64 md:h-96 bg-gray-100 relative">
                <img src="{{ $advertisement->image_path }}" alt="{{ $advertisement->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <div class="p-6 md:p-8">
            <div class="flex items-center gap-2 mb-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                    {{ $advertisement->category }}
                </span>
                <span class="text-gray-500 text-sm">
                    Posted {{ $advertisement->created_at->diffForHumans() }}
                </span>
            </div>

            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $advertisement->title }}</h1>

            <div class="prose prose-green max-w-none text-gray-600 mb-8">
                {!! nl2br(e($advertisement->description)) !!}
            </div>

            <div class="flex flex-col sm:flex-row gap-4 border-t border-gray-100 pt-6">
                <a href="{{ $advertisement->link }}" target="_blank" rel="noopener noreferrer" 
                   class="inline-flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-lg text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors shadow-sm">
                    Visit Website
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                </a>
                
                @if(Auth::id() === $advertisement->user_id || Auth::user()->role === 'admin')
                    <form action="{{ route('organization.ads.destroy', $advertisement) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this event?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full sm:w-auto inline-flex justify-center items-center px-6 py-3 border border-red-200 text-base font-medium rounded-lg text-red-700 bg-red-50 hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                            Delete Event
                        </button>
                    </form>
                @endif
            </div>
            
             <div class="mt-8 flex items-center pt-6 border-t border-gray-100">
                <div class="flex-shrink-0 h-10 w-10 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 font-bold">
                    {{ substr($advertisement->user->name, 0, 1) }}
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">Posted by {{ $advertisement->user->name }}</p>
                    @if($advertisement->user->role === 'organization')
                         <p class="text-xs text-gray-500">Organization</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
