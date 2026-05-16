@extends('layouts.app')

@section('title', 'Teacher Dashboard - NextPakistan')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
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
        color: #334155;
    }

    .dashboard-title {
        font-weight: 800;
        letter-spacing: -0.5px;
        color: var(--student-hover);
    }

    /* Modern Card Styling */
    .feature-card {
        background: #ffffff;
        border: 1px solid var(--card-border);
        border-radius: 1rem;
        padding: 1.5rem;
        height: 100%;
        transition: all 0.3s ease;
        text-decoration: none !important;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        border-color: var(--student-primary);
    }

    .icon-wrapper {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        transition: 0.3s;
        background-color: var(--icon-bg);
        color: var(--icon-color);
    }

    .feature-card:hover .icon-wrapper {
        background-color: var(--student-primary);
        color: white;
    }

    .action-link {
        color: var(--student-primary);
        font-weight: 600;
        font-size: 0.9rem;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        transition: color 0.2s;
    }
    
    .feature-card:hover .action-link {
        color: var(--student-hover);
    }

    .search-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 20px;
        transition: 0.3s;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .search-box:focus-within {
        border-color: var(--student-primary);
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    
    .empty-state-card {
        background: #ffffff;
        border: 2px dashed #e2e8f0;
        border-radius: 1.25rem;
        padding: 3rem 2rem;
        text-align: center;
        transition: all 0.3s;
    }

    .empty-state-card:hover {
        border-color: var(--student-primary);
        background: rgba(16, 185, 129, 0.02);
    }
</style>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
    <!-- Header Section -->
    <div class="py-12 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-center md:text-left">
            <h1 class="dashboard-title text-4xl md:text-5xl mb-2">
                @if($showGreeting)
                    <span id="greeting-container"><span id="dynamic-greeting">Welcome</span>, </span>{{ Auth::user()->name }}<span id="greeting-exclamation">!</span>
                @else
                    {{ Auth::user()->name }}
                @endif
            </h1>
            <p class="text-gray-500 text-lg">Share knowledge, upload resources, and guide students.</p>
        </div>
        <div class="w-full md:w-auto">
            <div class="search-box flex items-center w-full md:w-80">
                <i class="bi bi-search text-gray-400 mr-2"></i>
                <input type="text" id="dashboardSearch" class="w-full border-none focus:ring-0 p-0 text-gray-700 outline-none placeholder-gray-400" placeholder="Search features...">
            </div>
        </div>
    </div>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-2" id="cardGrid">
        
        <!-- Post Ads -->
        <!-- Post Ads -->
        <div class="grid-item" data-title="post ads create">
            <a href="{{ route('teacher.ads.create') }}" class="feature-card">
                <div class="icon-wrapper">
                    <i class="bi bi-megaphone"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Post Ads</h4>
                <p class="text-gray-500 text-sm mb-4">Announce workshops, courses, or events to students.</p>
                <div class="action-link flex justify-between items-center">
                    <span>Create New Ad</span>
                    <i class="bi bi-arrow-right ml-2"></i>
                </div>
                <!-- Small link to manage own ads -->
                <div class="mt-2 pt-2 border-t border-gray-100 text-xs text-center">
                    <object><a href="{{ route('teacher.ads.index') }}" class="text-gray-400 hover:text-emerald-600 font-medium">Manage my posted ads</a></object>
                </div>
            </a>
        </div>

        <!-- Browse Opportunities (Replaces My Ads) -->
        <div class="grid-item" data-title="campaigns manage ads items">
            <a href="{{ route('ads.index') }}" class="feature-card">
                <div class="icon-wrapper">
                    <i class="bi bi-search"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Browse Opportunities</h4>
                <p class="text-gray-500 text-sm mb-4">View advertisements posted by organizations and other teachers.</p>
                <div class="action-link">
                    View All Ads <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <!-- Upload Resource -->
        <div class="grid-item" data-title="upload resource share">
            <a href="{{ route('teacher.resources.create') }}" class="feature-card">
                <div class="icon-wrapper">
                    <i class="bi bi-cloud-upload"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Upload Resource</h4>
                <p class="text-gray-500 text-sm mb-4">Share learning materials, lectures, and tutorials.</p>
                <div class="action-link">
                    Add Resource <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <!-- Browse Resources -->
        <div class="grid-item" data-title="resources library browse">
            <a href="{{ route('resources.index') }}" class="feature-card">
                <div class="icon-wrapper">
                    <i class="bi bi-collection"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Browse Resources</h4>
                <p class="text-gray-500 text-sm mb-4">View the repository of educational materials.</p>
                <div class="action-link">
                    View Library <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <!-- Community Forum -->
        <div class="grid-item" data-title="community forum discussion">
            <a href="{{ route('community.index') }}" class="feature-card">
                <div class="icon-wrapper">
                    <i class="bi bi-people"></i>
                </div>
                <h4 class="font-bold text-gray-900 text-xl mb-1">Community Forum</h4>
                <p class="text-gray-500 text-sm mb-4">Join discussions and mentor students in the community.</p>
                <div class="action-link">
                    Enter Forum <i class="bi bi-arrow-right ml-2"></i>
                </div>
            </a>
        </div>

        <!-- Update Profile -->
        <div class="grid-item md:col-span-2 lg:col-span-1 border-t md:border-t-0" data-title="profile settings account">
             <a href="{{ route('profile.edit') }}" class="feature-card flex flex-row items-center gap-4">
                 <div class="flex-1">
                     <h4 class="font-bold text-gray-800 text-xl mb-2">Update Profile</h4>
                     <p class="text-gray-500 text-sm mb-3">Keep your teacher profile up to date.</p>
                     <div class="text-emerald-500 font-semibold text-sm flex items-center border-none p-0">
                         Edit Profile <i class="bi bi-arrow-right ml-2"></i>
                     </div>
                 </div>
                 <div class="hidden md:block">
                      <div class="bg-emerald-50 text-emerald-600 rounded-xl w-20 h-20 flex items-center justify-center text-3xl">
                         <i class="bi bi-person-gear"></i>
                     </div>
                 </div>
             </a>
        </div>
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
