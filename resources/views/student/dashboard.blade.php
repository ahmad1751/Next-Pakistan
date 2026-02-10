@extends('layouts.app')

@section('title', 'Student Dashboard - NextPakistan')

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
    .bg-soft-rose { background-color: #fef2f2; color: #f43f5e; }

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
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        border: none;
        color: white;
    }

    .profile-banner p { color: rgba(255, 255, 255, 0.8); }
</style>

<div class="container pb-5">
    <div class="header-section text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-7">
                <h1 class="dashboard-title display-5 mb-2">Student Hub</h1>
                <p class="text-muted lead">Your gateway to AI datasets, resources, and community growth.</p>
            </div>
            <div class="col-md-5 mt-4 mt-md-0">
                <div class="search-box d-flex align-items-center">
                    <i class="bi bi-search text-muted me-2"></i>
                    <input type="text" id="dashboardSearch" class="form-control border-0 shadow-none p-0" placeholder="Search resources or events...">
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2" id="cardGrid">
        <div class="col-md-6 col-lg-4 grid-item" data-title="datasets">
            <a href="{{ route('datasets.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-indigo">
                    <i class="bi bi-database-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Browse Datasets</h4>
                <p class="text-muted">Access curated local datasets optimized for Pakistani AI research.</p>
                <div class="mt-auto pt-3 border-top text-primary fw-semibold small">
                    Explore Data <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 grid-item" data-title="resources">
            <a href="{{ route('resources.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-amber">
                    <i class="bi bi-book-half"></i>
                </div>
                <h4 class="fw-bold text-dark">Learning Resources</h4>
                <p class="text-muted">Hand-picked tutorials, GitHub notebooks, and AI roadmaps.</p>
                <div class="mt-auto pt-3 border-top text-warning fw-semibold small">
                    Start Learning <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 grid-item" data-title="community">
            <a href="{{ route('community.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-rose">
                    <i class="bi bi-chat-heart-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Community Posts</h4>
                <p class="text-muted">Join discussions with peers and mentors across the country.</p>
                <div class="mt-auto pt-3 border-top text-danger fw-semibold small">
                    Join Discussion <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4 grid-item" data-title="events jobs">
            <a href="{{ route('ads.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-indigo">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <h4 class="fw-bold text-dark">Events & Jobs</h4>
                <p class="text-muted">Stay updated with AI seminars, hackathons, and internship calls.</p>
                <div class="mt-auto pt-3 border-top text-primary fw-semibold small">
                    View Opportunities <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-8 grid-item" data-title="profile settings">
            <a href="{{ route('profile.edit') }}" class="feature-card profile-banner">
                <div class="row align-items-center h-100">
                    <div class="col-sm-8">
                        <h4 class="fw-bold mb-2">Complete Your Profile</h4>
                        <p class="mb-0">Keep your information updated to get personalized recommendations and internship alerts.</p>
                    </div>
                    <div class="col-sm-4 text-center d-none d-sm-block">
                        <i class="bi bi-person-badge" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top border-white-50 fw-semibold">
                    Edit Account Details <i class="bi bi-arrow-right-short"></i>
                </div>
            </a>
        </div>
    </div>

    <!-- Featured Advertisements Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold mb-0" style="letter-spacing: -0.5px;">Featured Opportunities</h3>
                <a href="{{ route('ads.index') }}" class="text-decoration-none fw-semibold" style="color: #10b981;">
                    View All <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if(isset($ads) && $ads->count() > 0)
                <div class="row g-4">
                    @foreach($ads as $ad)
                        <div class="col-md-6 col-lg-4">
                            <div class="card border-0 shadow-sm h-100" style="border-radius: 1rem; overflow: hidden; transition: transform 0.3s;">
                                @if($ad->image_path)
                                    <img src="{{ $ad->image_path }}" alt="{{ $ad->title }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                        <i class="bi bi-image text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                                <div class="card-body">
                                    <span class="badge px-3 py-1 mb-2" style="background-color: #d1fae5; color: #059669; border-radius: 0.5rem;">
                                        {{ $ad->category }}
                                    </span>
                                    <h5 class="card-title fw-bold">{{ Str::limit($ad->title, 50) }}</h5>
                                    <p class="card-text text-muted small">{{ Str::limit($ad->description, 100) }}</p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <small class="text-muted">
                                            <i class="bi bi-building me-1"></i>{{ $ad->user->name ?? 'Organization' }}
                                        </small>
                                        <a href="{{ $ad->link }}" target="_blank" class="btn btn-sm px-3 py-2" style="background-color: #10b981; color: white; border-radius: 0.5rem; font-weight: 600;">
                                            Learn More <i class="bi bi-arrow-up-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No opportunities available at the moment. Check back soon!</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .card:hover {
        transform: translateY(-5px);
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('dashboardSearch');
        const cards = document.querySelectorAll('.grid-item');

        /**
         * Simple filter logic to find resources quickly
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
    });
</script>
@endsection