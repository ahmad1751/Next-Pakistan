@extends('layouts.app')

@section('title', 'Search Results - NextPakistan')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Search Results for "{{ $query }}"</h2>

    @if($users->isEmpty())
        <div class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
            No users found matching your search.
        </div>
    @else
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <ul class="divide-y divide-gray-200">
                @foreach($users as $user)
                    <li class="p-4 hover:bg-gray-50 transition flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <div class="w-10 h-10 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600 font-bold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <a href="{{ route('profile.show', $user) }}" class="font-medium text-gray-900 hover:text-emerald-600">
                                    {{ $user->name }}
                                </a>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                        <a href="{{ route('profile.show', $user) }}" class="text-emerald-600 hover:text-emerald-900 text-sm font-medium">View Profile</a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
@endsection
