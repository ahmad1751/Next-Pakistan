@extends('layouts.app')

@section('title', 'Teacher Dashboard - NextPakistan')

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

    .bg-soft-indigo { background-color: #ecfdf5; color: #059669; }
    .bg-soft-emerald { background-color: #d1fae5; color: #047857; }
    .bg-soft-amber { background-color: #fffbeb; color: #f59e0b; }
    .bg-soft-purple { background-color: #faf5ff; color: #a855f7; }

    .card:hover {
        transform: translateY(-5px);
    }
</style>

<div class="container pb-5">
    <div class="header-section text-center text-md-start">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="dashboard-title display-5 mb-2">Teacher Hub</h1>
                <p class="text-muted lead">Share knowledge, upload resources, and guide students.</p>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('teacher.resources.create') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-indigo">
                    <i class="bi bi-cloud-upload-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Upload Resource</h4>
                <p class="text-muted">Share learning materials, lectures, and tutorials with students.</p>
                <div class="mt-auto pt-3 border-top text-success fw-semibold small">
                    Add New Resource <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('resources.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-emerald">
                    <i class="bi bi-collection-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Browse Resources</h4>
                <p class="text-muted">View all learning materials and resources in the library.</p>
                <div class="mt-auto pt-3 border-top text-success fw-semibold small">
                    View Library <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('community.index') }}" class="feature-card">
                <div class="icon-wrapper bg-soft-amber">
                    <i class="bi bi-people-fill"></i>
                </div>
                <h4 class="fw-bold text-dark">Community Forum</h4>
                <p class="text-muted">Join discussions, answer questions, and mentor students.</p>
                <div class="mt-auto pt-3 border-top text-warning fw-semibold small">
                    Enter Forum <i class="bi bi-arrow-right ms-1"></i>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-12">
            <a href="{{ route('profile.edit') }}" class="feature-card" style="background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%); color: white; border: none;">
                <div class="row align-items-center h-100">
                    <div class="col-sm-8">
                        <h4 class="fw-bold mb-2">Update Your Profile</h4>
                        <p class="mb-0" style="color: rgba(255, 255, 255, 0.8);">Keep your information current to connect with students and share your expertise.</p>
                    </div>
                    <div class="col-sm-4 text-center d-none d-sm-block">
                        <i class="bi bi-person-badge" style="font-size: 4rem; opacity: 0.5;"></i>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-top border-white-50 fw-semibold">
                    Edit Profile <i class="bi bi-arrow-right-short"></i>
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
@endsection
