@extends('layouts.app')

@section('title', 'Student Dashboard - NextPakistan')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    /* Custom Theme setup for Tailwind usage */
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

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <!-- Header Section -->
    <div class="py-12 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-center md:text-left">
            <h1 class="dashboard-title text-4xl md:text-5xl font-bold mb-2">
                @if($showGreeting)
                    <span id="greeting-container"><span id="dynamic-greeting">Welcome</span>, </span>{{ Auth::user()->name }}<span id="greeting-exclamation">!</span>
                @else
                    {{ Auth::user()->name }}
                @endif
            </h1>
            <p class="text-gray-500 text-lg">Your gateway to AI datasets, resources, and community growth.</p>
        </div>
        <div class="w-full md:w-auto">
            <div class="flex items-center w-full md:w-80 bg-white border border-gray-200 rounded-xl px-4 py-3 shadow-sm focus-within:ring-2 focus-within:ring-emerald-500/20 focus-within:border-emerald-500 transition-all">
                <i class="bi bi-search text-gray-400 mr-2"></i>
                <input type="text" id="dashboardSearch" class="w-full border-none focus:ring-0 p-0 text-gray-700 outline-none placeholder-gray-400" placeholder="Search resources or events...">
            </div>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="cardGrid">
        <div class="grid-item h-full" data-title="datasets">
            <a href="{{ route('datasets.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-6 h-full flex flex-col hover:-translate-y-1 hover:shadow-lg hover:border-emerald-500 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <i class="bi bi-database"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Browse Datasets</h4>
                <p class="text-gray-500 text-sm mb-4">Access curated local datasets optimized for Pakistani AI research.</p>
                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center text-emerald-500 font-semibold text-sm group-hover:text-emerald-600">
                    Explore Data <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <div class="grid-item h-full" data-title="resources">
            <a href="{{ route('resources.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-6 h-full flex flex-col hover:-translate-y-1 hover:shadow-lg hover:border-emerald-500 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <i class="bi bi-book"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Learning Resources</h4>
                <p class="text-gray-500 text-sm mb-4">Hand-picked tutorials, GitHub notebooks, and AI roadmaps.</p>
                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center text-emerald-500 font-semibold text-sm group-hover:text-emerald-600">
                    Start Learning <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <div class="grid-item h-full" data-title="community">
            <a href="{{ route('community.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-6 h-full flex flex-col hover:-translate-y-1 hover:shadow-lg hover:border-emerald-500 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <i class="bi bi-people"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Community Posts</h4>
                <p class="text-gray-500 text-sm mb-4">Join discussions with peers and mentors across the country.</p>
                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center text-emerald-500 font-semibold text-sm group-hover:text-emerald-600">
                    Join Discussion <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <div class="grid-item h-full" data-title="events jobs">
            <a href="{{ route('ads.index') }}" class="group bg-white border border-gray-200 rounded-2xl p-6 h-full flex flex-col hover:-translate-y-1 hover:shadow-lg hover:border-emerald-500 transition-all duration-300">
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl mb-4 group-hover:bg-emerald-500 group-hover:text-white transition-colors">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Events & Jobs</h4>
                <p class="text-gray-500 text-sm mb-4">Stay updated with AI seminars, hackathons, and internship calls.</p>
                <div class="mt-auto pt-4 border-t border-gray-100 flex items-center text-emerald-500 font-semibold text-sm group-hover:text-emerald-600">
                    View Opportunities <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <div class="grid-item h-full md:col-span-2 lg:col-span-2" data-title="profile settings">
            <a href="{{ route('profile.edit') }}" class="group bg-white border border-gray-200 rounded-2xl p-0 h-full flex items-center hover:-translate-y-1 hover:shadow-lg hover:border-emerald-500 transition-all duration-300 overflow-hidden relative">
                <div class="p-6 flex-1">
                     <div class="flex items-center gap-6">
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 text-xl mb-2">Complete Your Profile</h4>
                            <p class="text-gray-500 mb-4">Keep your information updated to get personalized recommendations and internship alerts.</p>
                            <div class="flex items-center text-emerald-500 font-semibold text-sm group-hover:text-emerald-600">
                                Edit Account Details <i class="bi bi-arrow-right ml-2"></i>
                            </div>
                        </div>
                        <div class="hidden md:flex flex-shrink-0">
                             <div class="w-20 h-20 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-4xl">
                                <i class="bi bi-person-gear"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Featured Advertisements Section -->
    <div class="mt-12">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-2xl text-gray-900 tracking-tight">Featured Opportunities</h3>
            <a href="{{ route('ads.index') }}" class="text-emerald-500 font-semibold hover:text-emerald-600 flex items-center">
                View All <i class="bi bi-arrow-right ml-1"></i>
            </a>
        </div>

        @if(isset($ads) && $ads->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($ads as $ad)
                    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 h-full flex flex-col">
                        @if($ad->image_path)
                            <img src="{{ $ad->image_path }}" alt="{{ $ad->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="bg-gray-50 h-48 flex items-center justify-center">
                                <i class="bi bi-image text-gray-400 text-5xl"></i>
                            </div>
                        @endif
                        <div class="p-5 flex flex-col flex-1">
                            <div>
                                <span class="inline-block px-3 py-1 mb-2 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                    {{ $ad->category }}
                                </span>
                                <h5 class="font-bold text-gray-900 text-lg mb-2 line-clamp-1">{{ $ad->title }}</h5>
                                <p class="text-gray-500 text-sm mb-4 line-clamp-2">{{ Str::limit($ad->description, 100) }}</p>
                            </div>
                            <div class="mt-auto flex justify-between items-center pt-4 border-t border-gray-100">
                                <small class="text-gray-500 flex items-center">
                                    <i class="bi bi-building mr-1"></i>{{ $ad->user->name ?? 'Organization' }}
                                </small>
                                <a href="{{ $ad->link }}" target="_blank" class="bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-2 px-3 rounded-lg transition-colors flex items-center">
                                    Learn More <i class="bi bi-arrow-up-right ml-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12 bg-white rounded-2xl border border-dashed border-gray-300">
                <i class="bi bi-inbox text-gray-400 text-5xl mb-4 block"></i>
                <p class="text-gray-500">No opportunities available at the moment. Check back soon!</p>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('dashboardSearch');
        const cards = document.querySelectorAll('.grid-item');

        if(searchInput) {
            searchInput.addEventListener('input', (e) => {
                const query = e.target.value.toLowerCase();
                
                cards.forEach(card => {
                    const title = card.getAttribute('data-title').toLowerCase();
                    const isVisible = title.includes(query);
                    
                    card.style.display = isVisible ? 'block' : 'none';
                    
                    if (isVisible) {
                        card.style.opacity = '0';
                        setTimeout(() => {
                            card.style.transition = 'opacity 0.4s ease';
                            card.style.opacity = '1';
                        }, 10);
                    }
                });
            });
        }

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
