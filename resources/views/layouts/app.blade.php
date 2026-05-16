<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'NextPakistan')</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        
        /* Sidebar transition styles */
        .sidebar { transition: width 0.3s ease; }
        .sidebar-expanded { width: 16rem; } /* 64 */
        .sidebar-collapsed { width: 5.5rem; }
        
        /* Elements to hide when collapsed */
        .sidebar-collapsed .sidebar-text,
        .sidebar-collapsed .logo-text,
        .sidebar-collapsed .notification-badge { 
            display: none !important; 
        }
        
        /* Adjustments for collapsed view */
        .sidebar-collapsed .nav-item { 
            justify-content: center; 
            padding-left: 0; 
            padding-right: 0; 
        }
        .sidebar-collapsed .nav-item svg { margin-right: 0; margin-left: 0; }
        .sidebar-collapsed .profile-dropdown { pointer-events: none; }
        
        /* Search formatting when collapsed */
        .sidebar-collapsed .search-input { display: none; }
        .sidebar-collapsed .search-icon-wrapper { 
            position: static; 
            width: 100%; 
            display: flex; 
            justify-content: center; 
            padding-left: 0;
            pointer-events: auto;
        }
        .sidebar-collapsed .search-form {
            display: flex;
            justify-content: center;
            padding: 0.5rem;
            cursor: pointer;
        }
        .sidebar-collapsed .search-form:hover {
            background-color: #27272a;
            border-radius: 0.75rem;
        }
        
        /* Profile formatting when collapsed */
        .sidebar-collapsed .profile-wrapper { 
            padding-left: 0; 
            padding-right: 0; 
            justify-content: center; 
        }
        .sidebar-collapsed .profile-img { margin-right: 0; }
        
        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #3f3f46; border-radius: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #52525b; }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gray-50 text-gray-800 antialiased min-h-screen flex overflow-hidden">

    <!-- Dark Sidebar -->
    <aside id="desktop-sidebar" class="sidebar sidebar-expanded bg-[#121212] border-r border-[#27272a] flex-shrink-0 flex-col min-h-screen hidden md:flex sticky top-0 h-screen z-20 overflow-hidden text-[#a3a3a3]">
        
        <!-- Logo Area -->
        <div class="p-5 flex items-center h-[72px]">
            <a href="{{ route('home') }}" class="flex items-center gap-2 overflow-hidden w-full nav-item">
                <svg class="h-8 w-8 flex-shrink-0 text-green-600" viewBox="0 0 24 24" fill="currentColor">
                  <path fill-rule="evenodd" d="M15 9H9v6h6V9zM7 7a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2H7z" clip-rule="evenodd" />
                  <path d="M9 2H7v3h2V2zm4 0h-2v3h2V2zm4 0h-2v3h2V2zm0 17h-2v3h2v-3zm-4 0h-2v3h2v-3zm-4 0H7v3h2v-3zM5 7H2v2h3V7zm0 4H2v2h3v-2zm0 4H2v2h3v-2zm14-8h3v2h-3V7zm0 4h3v2h-3v-2zm0 4h3v2h-3v-2z" />
                </svg>
                <span class="text-2xl font-bold whitespace-nowrap logo-text tracking-tight text-green-600">NextPakistan</span>
            </a>
        </div>

        <!-- Search Bar -->
        @unless(request()->routeIs('login') || request()->routeIs('register'))
        <div class="px-3 pb-4">
            <form action="{{ route('profile.search') }}" method="GET" class="relative group search-form rounded-xl transition-colors">
                <label for="search" class="sr-only">Search</label>
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none search-icon-wrapper">
                    <svg class="h-5 w-5 text-gray-400 group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input id="search" name="query" class="block w-full pl-10 pr-3 py-2 border border-transparent rounded-xl leading-5 bg-[#1e1e1e] text-gray-200 placeholder-[#737373] focus:outline-none focus:bg-[#27272a] focus:text-white sm:text-sm transition-all duration-300 search-input" placeholder="Search" type="search">
            </form>
        </div>
        @endunless
        
        <!-- Divider -->
        <div class="px-3 mb-2">
            <div class="h-px bg-[#27272a] w-full"></div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-3 space-y-1 overflow-y-auto custom-scrollbar">
            @auth
            @if(auth()->user()->role === 'organization')
                <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Home</span>
                </a>
                <a href="{{ route('friends.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('friends.*') && !request()->query('tab') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('friends.*') && !request()->query('tab') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Friends</span>
                </a>
                <a href="{{ route('leaderboard.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('leaderboard.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('leaderboard.*') ? 'text-yellow-400' : 'text-yellow-500' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Leaderboard</span>
                </a>
                <a href="{{ route('organization.ads.create') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('*.ads.create') || request()->routeIs('ads.create') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('*.ads.create') || request()->routeIs('ads.create') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Post Ads</span>
                </a>
                <a href="{{ route('friends.index', ['tab' => 'requests']) }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('friends.*') && request()->query('tab') == 'requests' ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('friends.*') && request()->query('tab') == 'requests' ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">My Network</span>
                </a>
                <a href="{{ route('organization.ads.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('*.ads.index') || request()->routeIs('ads.index') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('*.ads.index') || request()->routeIs('ads.index') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Manage Campaigns</span>
                </a>
                <a href="{{ route('community.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('community.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('community.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Community Forum</span>
                </a>
                <a href="{{ route('datasets.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('datasets.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('datasets.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Browse Dataset</span>
                </a>
                <a href="{{ route('organization.datasets.create') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('*.datasets.create') || request()->routeIs('datasets.create') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('*.datasets.create') || request()->routeIs('datasets.create') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Upload Dataset</span>
                </a>
                        @elseif(auth()->user()->role === 'admin')
                <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Home</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">User Management</span>
                </a>
                <a href="{{ route('admin.ads.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('admin.ads.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('admin.ads.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Advertisements</span>
                </a>
                <a href="{{ route('admin.community.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('admin.community.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('admin.community.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Community Posts</span>
                </a>
                <a href="{{ route('admin.datasets.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('admin.datasets.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('admin.datasets.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Dataset Library</span>
                </a>

            @else
                {{-- Default Nav for other roles --}}
                <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('home') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('home') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Home</span>
                </a>
                <a href="{{ route('datasets.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('datasets.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('datasets.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Browse Datasets</span>
                </a>
                <a href="{{ route('resources.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('resources.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('resources.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Learning Resources</span>
                </a>
                <a href="{{ route('community.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('community.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('community.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Community Posts</span>
                </a>
                <a href="{{ route('ads.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('ads.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('ads.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Events &amp; Jobs</span>
                </a>
                <a href="{{ route('leaderboard.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('leaderboard.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('leaderboard.*') ? 'text-yellow-400' : 'text-yellow-500' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Leaderboard</span>
                </a>
                <a href="{{ route('friends.index') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('friends.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('friends.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Friends</span>
                </a>
            @endif
            @else
                {{-- Guest Nav --}}
                <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-sm font-medium rounded-xl {{ request()->routeIs('home') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group transition-colors nav-item">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 {{ request()->routeIs('home') ? 'text-white' : 'text-[#737373] group-hover:text-white' }} transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                    <span class="sidebar-text whitespace-nowrap">Home</span>
                </a>
            @endauth
        </nav>

        <!-- Bottom Actions (Notifications, Profile, Logout) -->
        <div class="px-3 pb-3 border-t border-[#27272a] pt-3">
            @auth
                <!-- Notifications -->
                <a href="{{ route('notifications.index') }}" class="flex items-center px-3 py-2.5 mb-1 text-sm font-medium rounded-xl hover:bg-[#1e1e1e] hover:text-white group transition-colors nav-item relative">
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 text-[#737373] group-hover:text-white transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Notifications</span>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="absolute right-3 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-white bg-red-500 rounded-full shadow-sm notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                        <!-- Small dot for collapsed state -->
                        <span class="absolute top-2 right-2 flex w-2 h-2 rounded-full bg-red-500 hidden sidebar-collapsed:flex"></span>
                    @endif
                </a>

                <!-- Profile -->
                <a href="{{ route('profile.me') }}" class="flex items-center w-full px-2 py-2 mb-1 rounded-xl hover:bg-[#1e1e1e] group transition-colors nav-item profile-wrapper">
                    <img class="h-8 w-8 rounded-full object-cover flex-shrink-0 border border-[#27272a] profile-img mr-3" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                    <div class="overflow-hidden sidebar-text">
                        <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-[#737373] truncate group-hover:text-gray-400">View profile</p>
                    </div>
                </a>
                
                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2 text-sm font-medium rounded-xl text-[#737373] hover:bg-[#1e1e1e] hover:text-white group transition-colors nav-item">
                        <svg class="w-5 h-5 flex-shrink-0 mr-3 transition-colors group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span class="sidebar-text whitespace-nowrap">Logout</span>
                    </button>
                </form>
            @else
                <div class="px-2 space-y-2 sidebar-text">
                    <a href="{{ route('login') }}" class="block text-center text-white border border-[#3f3f46] py-1.5 rounded-lg text-sm font-medium hover:bg-[#202020] transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="block text-center bg-white text-black py-1.5 rounded-lg text-sm font-medium hover:bg-gray-200 transition-colors">Register</a>
                </div>
                <div class="hidden sidebar-collapsed:block space-y-3 pt-2">
                    <a href="{{ route('login') }}" class="flex justify-center text-white hover:text-gray-300">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    </a>
                </div>
            @endauth
        </div>
    </aside>

    <!-- Main Content Area -->
    <div id="main-content" class="flex-1 flex flex-col min-h-screen min-w-0 bg-white transition-all duration-300 h-screen overflow-y-auto">
        
        <!-- Top Navigation Bar (with toggle button) -->
        <header class="bg-white border-b border-gray-100 h-[72px] flex-shrink-0 flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-10 w-full backdrop-blur-md bg-opacity-90">
            <div class="flex items-center">
                <!-- Desktop Minimize Sidebar Button -->
                <button id="toggle-sidebar-btn" class="hidden md:flex text-gray-500 hover:text-gray-800 hover:bg-gray-100 focus:outline-none p-2 rounded-lg mr-4 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                </button>
                
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-button" class="md:hidden text-gray-500 hover:text-gray-800 hover:bg-gray-100 focus:outline-none p-2 rounded-lg mr-4 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                
                <!-- Brand Mobile -->
                <a href="{{ route('home') }}" class="text-xl font-bold text-green-600 md:hidden">NextPakistan</a>
                
                <!-- Topbar Title Desktop -->
                <h1 class="text-lg font-semibold text-gray-800 hidden md:block">@yield('header_title', 'Home')</h1>
            </div>

            <div class="flex items-center space-x-3">
                @auth
                    <div class="flex items-center text-sm font-medium text-gray-600 mr-2 md:hidden">
                        {{ explode(' ', Auth::user()->name)[0] }}
                    </div>
                @endauth
            </div>
        </header>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu" class="hidden fixed inset-0 z-40 md:hidden bg-gray-900 bg-opacity-50 transition-opacity">
            <div class="fixed inset-y-0 left-0 flex flex-col w-64 max-w-xs bg-[#121212] shadow-xl pb-4 overflow-y-auto w-full transition-transform transform -translate-x-full duration-300" id="mobile-sidebar-panel">
                
                <div class="flex items-center justify-between p-4 h-[72px]">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 overflow-hidden w-full nav-item">
                        <svg class="h-8 w-8 flex-shrink-0 text-green-600" viewBox="0 0 24 24" fill="currentColor">
                          <path fill-rule="evenodd" d="M15 9H9v6h6V9zM7 7a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2V9a2 2 0 00-2-2H7z" clip-rule="evenodd" />
                          <path d="M9 2H7v3h2V2zm4 0h-2v3h2V2zm4 0h-2v3h2V2zm0 17h-2v3h2v-3zm-4 0h-2v3h2v-3zm-4 0H7v3h2v-3zM5 7H2v2h3V7zm0 4H2v2h3v-2zm0 4H2v2h3v-2zm14-8h3v2h-3V7zm0 4h3v2h-3v-2zm0 4h3v2h-3v-2z" />
                        </svg>
                        <span class="text-2xl font-bold whitespace-nowrap text-green-600 tracking-tight">NextPakistan</span>
                    </a>
                    <button id="close-mobile-menu" class="text-gray-400 hover:text-white mt-1 p-2 rounded-lg bg-[#202020]">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                
                @unless(request()->routeIs('login') || request()->routeIs('register'))
                <div class="px-3 mt-2">
                    <form action="{{ route('profile.search') }}" method="GET" class="relative group search-form rounded-xl transition-colors">
                        <label for="search-mobile" class="sr-only">Search</label>
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input id="search-mobile" name="query" class="block w-full pl-10 pr-3 py-2 border border-transparent rounded-xl leading-5 bg-[#1e1e1e] text-gray-200 placeholder-[#737373] focus:outline-none focus:bg-[#27272a] focus:text-white sm:text-sm shadow-inner" placeholder="Search" type="search">
                    </form>
                </div>
                @endunless

                <div class="px-3 mt-4">
                    <div class="h-px bg-[#27272a] w-full"></div>
                </div>

                <nav class="px-3 mt-4 space-y-1">
                    @auth
                    @if(auth()->user()->role === 'organization')
                        <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            Home
                        </a>
                        <a href="{{ route('friends.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('friends.*') && !request()->query('tab') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('friends.*') && !request()->query('tab') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Friends
                        </a>
                        <a href="{{ route('leaderboard.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('leaderboard.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('leaderboard.*') ? 'text-yellow-400' : 'text-yellow-500 group-hover:text-yellow-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            Leaderboard
                        </a>
                        <a href="{{ route('organization.ads.create') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('*.ads.create') || request()->routeIs('ads.create') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('*.ads.create') || request()->routeIs('ads.create') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                            Post Ads
                        </a>
                        <a href="{{ route('friends.index', ['tab' => 'requests']) }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('friends.*') && request()->query('tab') == 'requests' ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('friends.*') && request()->query('tab') == 'requests' ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                            My Network
                        </a>
                        <a href="{{ route('organization.ads.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('*.ads.index') || request()->routeIs('ads.index') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('*.ads.index') || request()->routeIs('ads.index') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            Manage Campaigns
                        </a>
                        <a href="{{ route('community.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('community.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('community.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Community Forum
                        </a>
                        <a href="{{ route('datasets.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('datasets.index') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('datasets.index') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                            Browse Dataset
                        </a>
                        <a href="{{ route('organization.datasets.create') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('*.datasets.create') || request()->routeIs('datasets.create') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('*.datasets.create') || request()->routeIs('datasets.create') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" /></svg>
                            Upload Dataset
                        </a>
                                        @elseif(auth()->user()->role === 'admin')
                        <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('home') || request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            Home
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('admin.users.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                            User Management
                        </a>
                        <a href="{{ route('admin.ads.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('admin.ads.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('admin.ads.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Advertisements
                        </a>
                        <a href="{{ route('admin.community.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('admin.community.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('admin.community.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" /></svg>
                            Community Posts
                        </a>
                        <a href="{{ route('admin.datasets.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('admin.datasets.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('admin.datasets.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2m-2-4h.01M17 16h.01" /></svg>
                            Dataset Library
                        </a>

                    @else
                        {{-- Default Mobile Nav --}}
                        <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('home') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('home') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            Home
                        </a>
                        <a href="{{ route('datasets.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('datasets.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('datasets.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" /></svg>
                            Browse Datasets
                        </a>
                        <a href="{{ route('resources.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('resources.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('resources.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            Learning Resources
                        </a>
                        <a href="{{ route('community.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('community.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('community.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Community Posts
                        </a>
                        <a href="{{ route('ads.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('ads.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#737373] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('ads.*') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Events &amp; Jobs
                        </a>
                        <a href="{{ route('leaderboard.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('leaderboard.*') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('leaderboard.*') ? 'text-yellow-400' : 'text-yellow-500 group-hover:text-yellow-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path></svg>
                            Leaderboard
                        </a>
                        <a href="{{ route('friends.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('friends.*') && !request()->query('tab') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('friends.*') && !request()->query('tab') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            Friends
                        </a>
                    @endif
                    @else
                        {{-- Guest Mobile Nav --}}
                        <a href="{{ route('home') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl {{ request()->routeIs('home') ? 'bg-[#1e1e1e] text-white' : 'text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white' }} group">
                            <svg class="w-5 h-5 mr-4 {{ request()->routeIs('home') ? 'text-white' : 'text-[#737373] group-hover:text-white' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                            Home
                        </a>
                    @endauth
                </nav>

                <div class="mt-auto px-3 pt-4 border-t border-[#27272a] space-y-1 pb-4">
                    @auth
                        <a href="{{ route('notifications.index') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white group relative">
                            <svg class="w-5 h-5 mr-4 text-[#737373] group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                            Notifications
                            @if(auth()->user()->unreadNotifications->count() > 0)
                                <span class="absolute right-3 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-500 rounded-full shadow-sm">{{ auth()->user()->unreadNotifications->count() }}</span>
                            @endif
                        </a>
                        <a href="{{ route('profile.me') }}" class="flex items-center px-3 py-2.5 text-base font-medium rounded-xl text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white group">
                            <img class="h-6 w-6 rounded-full object-cover mr-3 border border-[#27272a]" src="{{ Auth::user()->profile_photo_url }}" alt="" />
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-3 py-2.5 text-base font-medium rounded-xl text-[#a3a3a3] hover:bg-[#1e1e1e] hover:text-white group">
                                <svg class="w-5 h-5 flex-shrink-0 mr-4 group-hover:text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-center text-white border border-[#3f3f46] py-2 rounded-lg text-base font-medium hover:bg-[#202020]">Login</a>
                        <a href="{{ route('register') }}" class="block text-center bg-white text-black py-2 rounded-lg text-base font-medium hover:bg-gray-200">Register</a>
                    @endauth
                </div>
            </div>
            <!-- Dummy block to click outside to close the drawer -->
            <div class="flex-1 w-full" id="mobile-menu-overlay"></div>
        </div>

        <main class="flex-grow container mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full max-w-7xl">
            @if(session('status'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6 shadow-sm flex items-center" role="alert">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="block sm:inline">{{ session('status') }}</span>
                </div>
            @endif

            <div class="w-full pb-8">
                @yield('content')
            </div>

            <!-- Global Back Button -->
            <div class="mt-4 flex justify-center pb-4 w-full">
                <button onclick="window.history.back()" class="flex items-center justify-center px-6 py-2.5 bg-green-600 border border-transparent rounded-xl shadow-sm hover:bg-green-700 text-white text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Go Back
                </button>
            </div>
        </main>

        <footer class="bg-white border-t border-gray-100 mt-auto flex-shrink-0">
            <div class="max-w-7xl mx-auto flex py-6 px-4 sm:px-6 lg:px-8 text-center justify-center text-gray-500 text-sm">
                &copy; {{ date('Y') }} NextPakistan. All rights reserved.
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script>
        // Desktop Sidebar Toggle
        const desktopSidebar = document.getElementById('desktop-sidebar');
        const toggleSidebarBtn = document.getElementById('toggle-sidebar-btn');
        
        // Use local storage to remember sidebar state if possible
        const isCollapsed = localStorage.getItem('sidebar_collapsed') === 'true';
        if (isCollapsed && desktopSidebar) {
           desktopSidebar.classList.remove('sidebar-expanded');
           desktopSidebar.classList.add('sidebar-collapsed');
        }

        if (toggleSidebarBtn && desktopSidebar) {
            toggleSidebarBtn.addEventListener('click', function() {
                if (desktopSidebar.classList.contains('sidebar-expanded')) {
                    desktopSidebar.classList.remove('sidebar-expanded');
                    desktopSidebar.classList.add('sidebar-collapsed');
                    localStorage.setItem('sidebar_collapsed', 'true');
                } else {
                    desktopSidebar.classList.remove('sidebar-collapsed');
                    desktopSidebar.classList.add('sidebar-expanded');
                    localStorage.setItem('sidebar_collapsed', 'false');
                }
            });
        }

        // Mobile Menu Toggle
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const closeMobileMenu = document.getElementById('close-mobile-menu');
        const mobileSidebarPanel = document.getElementById('mobile-sidebar-panel');
        const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');

        function openMobileMenu() {
            mobileMenu.classList.remove('hidden');
            // Small timeout to allow transition to apply
            setTimeout(() => {
                mobileSidebarPanel.classList.remove('-translate-x-full');
            }, 10);
        }

        function closeMobileMenuFunc() {
            mobileSidebarPanel.classList.add('-translate-x-full');
            setTimeout(() => {
                mobileMenu.classList.add('hidden');
            }, 300); // Wait for transition
        }

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', openMobileMenu);
        }
        
        if (closeMobileMenu) {
            closeMobileMenu.addEventListener('click', closeMobileMenuFunc);
        }
        
        if (mobileMenuOverlay) {
            mobileMenuOverlay.addEventListener('click', closeMobileMenuFunc);
        }
    </script>
</body>
</html>
