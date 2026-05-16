@extends('layouts.app')

@section('title', 'Leaderboard - NextPakistan')

@section('content')
<div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center bg-gray-50">
        <div>
            <h2 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                <svg class="w-6 h-6 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
                Leaderboard
            </h2>
            <p class="text-sm text-gray-600 mt-1">Top users ranked by engagement points (Posts: +10, Comments: +5, Likes: +2).</p>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rank</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Points</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $index => $user)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($index == 0)
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full border-2 border-yellow-400 bg-yellow-100 text-yellow-600 font-bold">1</span>
                            @elseif($index == 1)
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full border-2 border-gray-400 bg-gray-100 text-gray-600 font-bold">2</span>
                            @elseif($index == 2)
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full border-2 border-orange-400 bg-orange-100 text-orange-600 font-bold">3</span>
                            @else
                                <span class="text-gray-600 font-semibold ml-2">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                </div>
                                <div class="ml-4">
                                    <a href="{{ route('profile.show', $user) }}" class="text-sm font-medium text-gray-900 hover:text-green-600 transition">
                                        {{ $user->name }}
                                    </a>
                                    <div class="text-xs text-gray-500 mt-0.5">
                                        {{ ucfirst($user->role) }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                {{ number_format($user->points) }} pts
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500 italic">No users found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
