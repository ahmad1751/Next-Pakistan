@extends('layouts.app')

@section('title', 'Organization Dashboard - NextPakistan')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --student-primary: #10b981;
        --student-secondary: #059669;
        --student-bg: #f0fdf4;
        --card-border: #d1fae5;
    }

    body {
        background-color: var(--student-bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
    }

    .header-section {
        padding: 3rem 0;
        background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.05), transparent);
    }

    .dashboard-title {
        font-weight: 800;
        letter-spacing: -1px;
        color: #0f172a;
    }

    /* Modern Card Styling */
    .feature-card {
        background: #ffffff;
        border: 1px solid var(--card-border);
        border-radius: 1.25rem;
        padding: 1.75rem;
        height: 100%;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-decoration: none !important;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        border-color: var(--student-primary);
    }

    .icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1.25rem;
        font-size: 1.5rem;
        transition: 0.3s;
    }

    .feature-card:hover .icon-wrapper {
        transform: scale(1.1);
    }

    /* Contextual Colors */
    .bg-soft-indigo { background-color: #ecfdf5; color: #059669; }
    .bg-soft-emerald { background-color: #d1fae5; color: #047857; }
    .bg-soft-amber { background-color: #fffbeb; color: #f59e0b; }
    .bg-soft-purple { background-color: #faf5ff; color: #a855f7; }

    .search-box {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 20px;
        transition: 0.3s;
    }

    .search-box:focus-within {
        border-color: var(--student-primary);
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .profile-banner {
        background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%);
        border: none;
        color: white;
    }

    .profile-banner p { color: rgba(255, 255, 255, 0.8); }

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
        background: rgba(99, 102, 241, 0.02);
    }
</style>

<div class="container pb-5">
    <div class="header-section text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="dashboard-title display-5 mb-2">Organization Hub</h1>
                <p class="text-muted lead">Manage your AI events and connect with the Pakistan AI community.</p>
            </div>
            <div class="col-md-5 mt-4 mt-md-0">
                <div class="search-box d-flex align-items-center">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="dashboardSearch" class="form-control border-0 shadow-none p-0" placeholder="Search features...">
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2" id="cardGrid">
        <div class="col-md-6 col-lg-4 grid-item" data-title="post ads create">
            <a href="{{ route('organization.ads.create') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-indigo">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Post Ads</h4>
                <p class="text-muted">Reach thousands of AI enthusiasts across Pakistan with your events.</p>
                <div class="mt-auto pt-3 border-top text-primary fw-semibold small">
                    Create New Ad <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 grid-item" data-title="campaigns manage ads">
            <a href="{{ route('organization.ads.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-purple">
                    <i class="bi bi-collection-play-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Manage Campaigns</h4>
                <p class="text-muted">Monitor performance and manage your existing advertisements.</p>
                <div class="mt-auto pt-3 border-top text-purple fw-semibold small" style="color: #a855f7;">
                    View My Ads <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 grid-item" data-title="community forum discussion">
            <a href="{{ route('community.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-emerald">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Community Forum</h4>
                <p class="text-muted">Join discussions and collaborate on AI initiatives with students.</p>
                <div class="mt-auto pt-3 border-top text-success fw-semibold small">
                    Enter Forum <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 grid-item" data-title="datasets browse">
            <a href="{{ route('datasets.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-amber">
                    <i class="bi bi-database-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Browse Datasets</h4>
                <p class="text-muted">Access curated datasets for AI research and development.</p>
                <div class="mt-auto pt-3 border-top text-warning fw-semibold small">
                    Explore Data <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-8 grid-item" data-title="profile settings account">
            <a href="{{ route('profile.edit') }}" class="feature-card profile-banner">
                <div class="row align-items-center h-100">
                    <div class="col-sm-8">
                        <h4 class="fw-bold mb-2">Update Organization Profile</h4>
                        <p class="mb-0">Keep your information current to maximize visibility and engagement.</p>
                    </div>
                    <div class="col-sm-4 text-center d-none d-sm-block">
                        <i class="bi bi-building" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top border-white-50 fw-semibold">
                    Edit Organization Details <i class="bi bi-arrow-right-short"></i>
                </div>
            </a>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0" style="letter-spacing: -0.5px;">Recent Activity</h3>
                <span class="badge bg-light text-muted border px-3 py-2">Updated just now</span>
            </div>

            <div class="empty-state-card" id="ad-container">
                <div class="mb-3 text-muted">
                    <i class="bi bi-clipboard2-x" style="font-size: 3rem;"></i>
                </div>
                <h4 class="fw-bold mb-2">No Active Ads Found</h4>
                <p class="text-muted mx-auto mb-4" style="max-width: 400px;">
                    You haven't posted any AI event advertisements yet. Start by creating your first ad to reach your audience.
                </p>
                <a href="{{ route('organization.ads.create') }}" class="btn btn-primary px-4 py-2" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); border: none; border-radius: 0.75rem; font-weight: 600;">
                    <i class="bi bi-plus-lg me-2"></i>Post Your First Ad
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('dashboardSearch');
        const cards = document.querySelectorAll('.grid-item');

        /**
         * Simple filter logic to find features quickly
         */
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase();
            
            cards.forEach(card => {
                const title = card.getAttribute('data-title').toLowerCase();
                const isVisible = title.includes(query);
                
                card.style.display = isVisible ? 'block' : 'none';
                
                // Add a small fade animation
                if (isVisible) {
                    card.style.opacity = '0';
                    setTimeout(() => {
                        card.style.transition = 'opacity 0.4s ease';
                        card.style.opacity = '1';
                    }, 10);
                }
            });
        });

        /**
         * Dynamic Greeting Logic
         */
        const hour = new Date().getHours();
        let greeting = "Welcome back";
        if (hour < 12) greeting = "Good Morning";
        else if (hour < 18) greeting = "Good Afternoon";
        else greeting = "Good Evening";
        
        // Update the title with greeting
        const titleElement = document.querySelector('.dashboard-title');
        if (titleElement) {
            titleElement.textContent = `${greeting}, Organization!`;
        }

        // Add fade-in effect
        const container = document.querySelector('.container');
        if (container) {
            container.style.opacity = '0';
            container.style.transition = 'opacity 0.8s ease-out';
            setTimeout(() => container.style.opacity = '1', 50);
        }
    });
</script>
@endsection