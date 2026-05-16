@extends('layouts.app')

@section('title', 'Admin Dashboard - NextPakistan')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* Custom Theme Colors mapped to Tailwind-like usage if needed, but primarily using Tailwind utilities */
    :root {
        --student-primary: #10b981;    /* Emerald 500 */
        --student-hover: #059669;      /* Emerald 600 */
        --student-bg: #f8fafc;         /* Slate 50 */
        --card-border: #e2e8f0;        /* Slate 200 */
        --icon-bg: #ecfdf5;            /* Emerald 50 */
        --icon-color: #059669;         /* Emerald 600 */
    }

    body {
        background-color: var(--student-bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .dashboard-title {
        color: var(--student-hover);
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- Header -->
    <div class="border-b border-gray-200 pb-8 mb-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h1 class="text-3xl font-bold text-emerald-600 mb-2">
                    @if($showGreeting)
                        <span id="greeting-container"><span id="dynamic-greeting">Welcome</span>, </span>{{ Auth::user()->name }}<span id="greeting-exclamation">!</span>
                    @else
                        {{ Auth::user()->name }}
                    @endif
                </h1>
                <p class="text-gray-500 flex items-center">
                    <i class="bi bi-shield-check mr-2 text-emerald-500"></i>
                    Comprehensive platform oversight and management
                </p>
            </div>
            <div class="flex items-center bg-white border border-gray-200 rounded-full px-4 py-2 shadow-sm">
                <i class="bi bi-calendar3 mr-2 text-emerald-500"></i>
                <span class="text-gray-700 font-medium">{{ now()->format('M d, Y') }}</span>
            </div>
        </div>
    </div>

    <!-- Alert for Pending Items -->
    @if($stats['pending_ads'] > 0 || $stats['pending_posts'] > 0)
    <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-8 flex flex-col md:flex-row items-start md:items-center gap-4 shadow-sm">
        <i class="bi bi-exclamation-triangle-fill text-amber-500 text-3xl"></i>
        <div class="flex-grow">
            <h6 class="font-bold text-amber-900 text-lg">Pending Approvals Needed</h6>
            <p class="text-amber-800 text-sm mt-1">
                @if($stats['pending_ads'] > 0)
                    <strong>{{ $stats['pending_ads'] }}</strong> advertisement(s)
                @endif
                @if($stats['pending_ads'] > 0 && $stats['pending_posts'] > 0) and @endif
                @if($stats['pending_posts'] > 0)
                    <strong>{{ $stats['pending_posts'] }}</strong> community post(s)
                @endif
                require your review.
            </p>
        </div>
        <div class="flex gap-2 mt-2 md:mt-0">
            @if($stats['pending_ads'] > 0)
                <a href="{{ route('admin.ads.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-full text-sm transition-colors shadow-sm">
                    Review Ads
                </a>
            @endif
            @if($stats['pending_posts'] > 0)
                <a href="{{ route('admin.community.index') }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded-full text-sm transition-colors shadow-sm">
                    Review Posts
                </a>
            @endif
        </div>
    </div>
    @endif

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <!-- Total Users -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 hover:border-emerald-500 border-t-4 border-t-transparent hover:border-t-emerald-500 hover:-translate-y-1 transform">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4">
                <i class="bi bi-people"></i>
            </div>
            <div class="mb-4">
                <h6 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total Users</h6>
                <h2 class="text-3xl font-bold text-gray-800">{{ $stats['total_users'] }}</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-600">
                    {{ $stats['students'] }} Students
                </span>
                <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-gray-100 text-gray-600">
                    {{ $stats['teachers'] }} Teachers
                </span>
            </div>
        </div>
        
        <!-- Advertisements -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 hover:border-emerald-500 border-t-4 border-t-transparent hover:border-t-emerald-500 hover:-translate-y-1 transform">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4">
                <i class="bi bi-megaphone"></i>
            </div>
            <div class="mb-4">
                <h6 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Advertisements</h6>
                <h2 class="text-3xl font-bold text-gray-800">{{ $stats['total_ads'] }}</h2>
            </div>
            @if($stats['pending_ads'] > 0)
                <div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                    <i class="bi bi-clock-fill mr-1"></i>
                    {{ $stats['pending_ads'] }} Pending Review
                </div>
            @else
                <div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    All Reviewed
                </div>
            @endif
        </div>

        <!-- Community Posts -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 hover:border-emerald-500 border-t-4 border-t-transparent hover:border-t-emerald-500 hover:-translate-y-1 transform">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4">
                <i class="bi bi-chat-dots"></i>
            </div>
            <div class="mb-4">
                <h6 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Community Posts</h6>
                <h2 class="text-3xl font-bold text-gray-800">{{ $stats['total_posts'] }}</h2>
            </div>
            @if($stats['pending_posts'] > 0)
                <div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                    <i class="bi bi-clock-fill mr-1"></i>
                    {{ $stats['pending_posts'] }} Pending Review
                </div>
            @else
                <div class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    All Reviewed
                </div>
            @endif
        </div>

        <!-- Total Datasets -->
        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow duration-300 hover:border-emerald-500 border-t-4 border-t-transparent hover:border-t-emerald-500 hover:-translate-y-1 transform">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4">
                <i class="bi bi-database"></i>
            </div>
            <div class="mb-4">
                <h6 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Total Datasets</h6>
                <h2 class="text-3xl font-bold text-gray-800">{{ $stats['total_datasets'] }}</h2>
            </div>
            <div class="text-gray-500 text-xs flex items-center">
                <i class="bi bi-file-earmark-arrow-up mr-1"></i>
                Research Resources
            </div>
        </div>
    </div>

    <!-- Management Grid -->
    <h4 class="text-xl font-bold text-emerald-600 mb-6 flex items-center">
        <i class="bi bi-gear-fill mr-2"></i>System Management
    </h4>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <a href="{{ route('admin.users.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-emerald-500 hover:shadow-lg transition-all duration-300 text-center block h-full">
            <div class="mb-4 text-emerald-500 group-hover:text-emerald-600 transition-colors text-4xl">
                <i class="bi bi-person-gear"></i>
            </div>
            <h5 class="font-bold text-gray-800 mb-2 text-lg">User Management</h5>
            <p class="text-gray-500 text-sm">View, search, and manage all registered users</p>
        </a>

        <a href="{{ route('admin.ads.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-emerald-500 hover:shadow-lg transition-all duration-300 text-center block h-full">
            <div class="mb-4 text-emerald-500 group-hover:text-emerald-600 transition-colors text-4xl">
                <i class="bi bi-images"></i>
            </div>
            <h5 class="font-bold text-gray-800 mb-2 text-lg">Advertisements</h5>
            <p class="text-gray-500 text-sm">Approve, reject, and manage platform ads</p>
        </a>

        <a href="{{ route('admin.community.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-emerald-500 hover:shadow-lg transition-all duration-300 text-center block h-full">
            <div class="mb-4 text-emerald-500 group-hover:text-emerald-600 transition-colors text-4xl">
                <i class="bi bi-chat-square-text"></i>
            </div>
            <h5 class="font-bold text-gray-800 mb-2 text-lg">Community Posts</h5>
            <p class="text-gray-500 text-sm">Moderate forum discussions and user posts</p>
        </a>

        <a href="{{ route('admin.datasets.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-8 hover:border-emerald-500 hover:shadow-lg transition-all duration-300 text-center block h-full">
            <div class="mb-4 text-emerald-500 group-hover:text-emerald-600 transition-colors text-4xl">
                <i class="bi bi-hdd-network"></i>
            </div>
            <h5 class="font-bold text-gray-800 mb-2 text-lg">Dataset Library</h5>
            <p class="text-gray-500 text-sm">Manage uploaded research datasets</p>
        </a>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const hour = new Date().getHours();
        let greeting = "Welcome back";
        if (hour < 12) greeting = "Good Morning";
        else if (hour < 18) greeting = "Good Afternoon";
        else greeting = "Good Evening";
        
        const greetingElement = document.getElementById('dynamic-greeting');
        if (greetingElement) {
            greetingElement.textContent = greeting;
        }

        const hideGreeting = () => {
            const container = document.getElementById('greeting-container');
            const exclamation = document.getElementById('greeting-exclamation');
            if (container) container.style.display = 'none';
            if (exclamation) exclamation.style.display = 'none';
        };

        // If server delivers a fresh greeting, it's a new login/tab session for PHP
        // Clear client flag to ensure we show it this once
        @if($showGreeting)
            sessionStorage.removeItem('dashboard_greeted_session');
        @endif

        if (sessionStorage.getItem('dashboard_greeted_session')) {
            hideGreeting();
        } else {
            sessionStorage.setItem('dashboard_greeted_session', 'true');
        }

        // Handle browser back button 
        window.addEventListener('pageshow', (event) => {
            if (sessionStorage.getItem('dashboard_greeted_session')) {
                hideGreeting();
            }
        });
    });
</script>
@endsection
