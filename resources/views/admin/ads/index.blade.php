@extends('layouts.app')

@section('title', 'Ad Management - Admin')
@section('header_title', 'Advertisement Management')

@section('content')
<div class="space-y-6">
    <!-- Header & Stats -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Advertisement Management</h1>
            <p class="text-gray-500 mt-1">Manage and moderate platform advertisements.</p>
        </div>
        
        <div class="flex gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                <div class="p-2 bg-green-50 rounded-lg text-green-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Approved</p>
                    <p class="text-xl font-bold text-gray-900">{{ $ads->where('status', 'approved')->count() }}</p>
                </div>
            </div>
            
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center gap-3">
                <div class="p-2 bg-yellow-50 rounded-lg text-yellow-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase">Pending</p>
                    <p class="text-xl font-bold text-gray-900">{{ $ads->where('status', 'pending')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

@if(session('status'))
    <div class="mb-4 p-4 text-sm text-green-700 bg-green-50 rounded-xl border border-green-200" role="alert">
        {{ session('status') }}
    </div>
@endif

<!-- Tailwind Tabs -->
<div class="mb-6 border-b border-gray-200">
    <ul class="flex flex-wrap -mb-px text-sm font-medium text-center text-gray-500" id="adTabs" role="tablist">
        <li class="mr-2" role="presentation">
            <button class="inline-flex p-4 border-b-2 rounded-t-lg active group text-green-600 border-green-600 font-bold" id="pending-tab" data-target="#pending" type="button" role="tab">
                Pending Approval
                <span class="ml-2 bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $ads->where('status', 'pending')->count() }}</span>
            </button>
        </li>
        <li class="mr-2" role="presentation">
            <button class="inline-flex p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="approved-tab" data-target="#approved" type="button" role="tab">
                Approved
                <span class="ml-2 bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">{{ $ads->where('status', 'approved')->count() }}</span>
            </button>
        </li>
        <li class="mr-2" role="presentation">
            <button class="inline-flex p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="all-tab" data-target="#all" type="button" role="tab">
                All Ads
            </button>
        </li>
    </ul>
</div>

<div id="tabContents">
    <!-- PENDING -->
    <div class="tab-panel active" id="pending">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($ads->where('status', 'pending') as $ad)
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col">
                    <!-- Image -->
                    <div class="relative h-48 bg-gray-100 flex items-center justify-center">
                        @if($ad->image_path)
                            <img src="{{ $ad->image_path }}" class="w-full h-full object-cover" alt="{{ $ad->title }}">
                        @else
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        @endif
                        <span class="absolute top-3 right-3 bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full border border-yellow-200 shadow-sm">Pending</span>
                    </div>
                    <!-- Content -->
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="mb-2">
                            <span class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded border border-gray-200">{{ $ad->category }}</span>
                        </div>
                        <h5 class="text-lg font-bold text-gray-900 mb-2 truncate">{{ $ad->title }}</h5>
                        <p class="text-sm text-gray-500 mb-4 flex-1 line-clamp-2">{{ $ad->description }}</p>
                        
                        <div class="flex items-center pt-4 border-t border-gray-100 mb-4">
                            <div class="bg-green-100 text-green-700 w-8 h-8 rounded-full flex items-center justify-center mr-2 font-bold text-sm">
                                {{ substr($ad->user->name ?? 'O', 0, 1) }}
                            </div>
                            <span class="text-sm font-semibold text-gray-700">{{ $ad->user->name ?? 'Organization' }}</span>
                        </div>
                        
                        <div class="flex flex-col gap-2">
                            <form action="{{ route('admin.ads.updateStatus', $ad) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition-colors flex justify-center items-center">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Approve Ad
                                </button>
                            </form>
                            <div class="flex gap-2">
                                <form action="{{ route('admin.ads.updateStatus', $ad) }}" method="POST" class="w-1/2">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="w-full bg-white hover:bg-red-50 text-red-600 font-bold py-2 px-4 border border-red-200 rounded-lg transition-colors">Reject</button>
                                </form>
                                <a href="{{ $ad->link }}" target="_blank" class="w-1/2 text-center bg-white hover:bg-gray-50 text-gray-700 font-bold py-2 px-4 border border-gray-200 rounded-lg transition-colors">Preview</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full">
                    <div class="text-center py-12 bg-white rounded-xl border-2 border-dashed border-gray-200">
                        <svg class="w-16 h-16 mx-auto text-green-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h4 class="text-lg font-bold text-gray-700">All Caught Up!</h4>
                        <p class="text-gray-500">No pending advertisements to review.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- APPROVED -->
    <div class="tab-panel hidden" id="approved">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($ads->where('status', 'approved') as $ad)
                <div class="bg-white rounded-xl border border-green-100 shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                    <div class="relative h-48 bg-gray-100 flex items-center justify-center">
                        @if($ad->image_path)
                            <img src="{{ $ad->image_path }}" class="w-full h-full object-cover" alt="{{ $ad->title }}">
                        @else
                            <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        @endif
                        <span class="absolute top-3 right-3 bg-green-100 text-green-800 text-xs font-bold px-3 py-1 rounded-full border border-green-200 shadow-sm flex items-center">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Approved
                        </span>
                    </div>
                    <div class="p-5">
                        <h5 class="text-lg font-bold text-gray-900 mb-4 truncate">{{ $ad->title }}</h5>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-500 font-semibold">{{ $ad->user->name ?? 'Organization' }}</span>
                            <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" onsubmit="return confirm('Delete this ad?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:bg-red-50 p-2 rounded-full transition-colors" title="Delete">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    No approved advertisements yet.
                </div>
            @endforelse
        </div>
    </div>

    <!-- ALL ADS -->
    <div class="tab-panel hidden" id="all">
        <div class="bg-white border border-gray-100 shadow-sm rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-xs uppercase tracking-wider text-gray-500">
                            <th class="px-6 py-4 font-semibold">Ad Details</th>
                            <th class="px-6 py-4 font-semibold">User</th>
                            <th class="px-6 py-4 font-semibold">Status</th>
                            <th class="px-6 py-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($ads as $ad)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        @if($ad->image_path)
                                            <img src="{{ $ad->image_path }}" class="w-12 h-12 rounded object-cover mr-4" alt="Ad">
                                        @else
                                            <div class="w-12 h-12 bg-gray-100 rounded flex items-center justify-center mr-4">
                                                <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-gray-800">{{ Str::limit($ad->title, 40) }}</div>
                                            <div class="text-sm text-gray-500">{{ $ad->category }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-800">{{ $ad->user->name ?? 'Org' }}</div>
                                    <div class="text-xs text-gray-500">{{ $ad->created_at->format('M d, Y') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if($ad->status == 'approved') 
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                            Approved
                                        </span>
                                    @elseif($ad->status == 'pending') 
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                            Pending
                                        </span>
                                    @else 
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                            Rejected
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this ad?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Delete">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-gray-500">No advertisements found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .tab-panel { display: none; }
    .tab-panel.active { display: block; }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('#adTabs button');
        const panels = document.querySelectorAll('.tab-panel');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                // Remove active classes from all tabs
                tabs.forEach(t => {
                    t.classList.remove('text-green-600', 'border-green-600', 'active');
                    t.classList.add('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300');
                });
                // Add active classes to clicked tab
                tab.classList.remove('border-transparent', 'hover:text-gray-600', 'hover:border-gray-300');
                tab.classList.add('text-green-600', 'border-green-600', 'active');

                // Hide all panels
                panels.forEach(p => {
                    p.classList.remove('active');
                    p.classList.add('hidden');
                });
                
                // Show target panel
                const targetId = tab.getAttribute('data-target');
                const targetPanel = document.querySelector(targetId);
                targetPanel.classList.remove('hidden');
                targetPanel.classList.add('active');
            });
        });
    });
</script>
@endsection
</div>
