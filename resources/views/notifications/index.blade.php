@extends('layouts.app')

@section('title', 'Notifications - NextPakistan')

@section('content')
<div class="max-w-4xl mx-auto bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-bold text-gray-800">Notifications</h2>
        @if($notifications->isNotEmpty())
            <span class="text-sm text-gray-500">Marked as read</span>
        @endif
    </div>

    <div class="divide-y divide-gray-100">
        @forelse($notifications as $notification)
            <div class="p-4 hover:bg-gray-50 transition {{ $notification->read_at ? 'opacity-75' : 'bg-blue-50' }}">
                <div class="flex items-start">
                    <div class="flex-shrink-0 pt-0.5">
                        <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-indigo-100 text-indigo-500">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                            </svg>
                        </span>
                    </div>
                    <div class="ml-3 w-0 flex-1">
                        <p class="text-sm font-medium text-gray-900">
                            {{ $notification->data['message'] ?? 'New Notification' }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            {{ $notification->created_at->diffForHumans() }}
                        </p>
                        @if(isset($notification->data['advertisement_id']))
                            <div class="mt-2">
                                <a href="{{ route('ads.show', $notification->data['advertisement_id']) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                    View Advertisement <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="p-8 text-center text-gray-500">
                <p>No notifications yet.</p>
            </div>
        @endforelse
    </div>

    <div class="p-4 border-t border-gray-200">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
