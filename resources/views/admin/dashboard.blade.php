@extends('layouts.app')

@section('title', 'Admin Dashboard - NextPakistan')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
    body { 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        min-height: 100vh;
    }
    
    .dashboard-header {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        border: 1px solid #e5e7eb;
    }
    
    .stats-card {
        background: white;
        border-radius: 16px;
        padding: 1.75rem;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
    }
    .stats-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        margin-bottom: 1rem;
    }
    
    .icon-green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
    .icon-blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); color: white; }
    .icon-purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; }
    .icon-orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }

    .management-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        text-decoration: none;
        color: #1f2937;
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
        display: block;
        height: 100%;
    }
    .management-card:hover {
        border-color: #10b981;
        background: linear-gradient(135deg, #f0fdf4 0%, white 100%);
        transform: translateY(-4px);
        box-shadow: 0 12px 20px -5px rgba(16, 185, 129, 0.2);
        color: #059669;
    }
    
    .alert-green {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border-left: 4px solid #f59e0b;
        border-radius: 12px;
        padding: 1.25rem;
    }
</style>

<div class="container py-5">
    <!-- Header -->
    <div class="dashboard-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="fw-bold mb-2" style="color: #059669;">Admin Dashboard</h1>
                <p class="text-muted mb-0">
                    <i class="bi bi-shield-check-fill text-success me-2"></i>
                    Comprehensive platform oversight and management
                </p>
            </div>
            <div class="text-end">
                <div class="badge bg-white text-dark border px-3 py-2 fs-6">
                    <i class="bi bi-calendar3 me-2 text-success"></i>
                    {{ now()->format('M d, Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Alert for Pending Items -->
    @if($stats['pending_ads'] > 0 || $stats['pending_posts'] > 0)
    <div class="alert-green mb-4 d-flex align-items-center">
        <i class="bi bi-exclamation-triangle-fill fs-3 me-3" style="color: #d97706;"></i>
        <div class="flex-grow-1">
            <h6 class="fw-bold mb-1" style="color: #92400e;">Pending Approvals Needed</h6>
            <p class="mb-0 small" style="color: #78350f;">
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
        <div>
            @if($stats['pending_ads'] > 0)
                <a href="{{ route('admin.ads.index') }}" class="btn btn-warning btn-sm rounded-pill px-4 me-2 fw-bold">
                    Review Ads
                </a>
            @endif
            @if($stats['pending_posts'] > 0)
                <a href="{{ route('admin.community.index') }}" class="btn btn-warning btn-sm rounded-pill px-4 fw-bold">
                    Review Posts
                </a>
            @endif
        </div>
    </div>
    @endif

    <!-- Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="stats-card">
                <div class="stat-icon icon-blue">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="mb-3">
                    <h6 class="text-uppercase text-muted fw-bold small mb-1">Total Users</h6>
                    <h2 class="display-5 fw-bold mb-0" style="color: #1f2937;">{{ $stats['total_users'] }}</h2>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                        {{ $stats['students'] }} Students
                    </span>
                    <span class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                        {{ $stats['teachers'] }} Teachers
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="stats-card">
                <div class="stat-icon icon-green">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <div class="mb-3">
                    <h6 class="text-uppercase text-muted fw-bold small mb-1">Advertisements</h6>
                    <h2 class="display-5 fw-bold mb-0" style="color: #1f2937;">{{ $stats['total_ads'] }}</h2>
                </div>
                @if($stats['pending_ads'] > 0)
                    <div class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">
                        <i class="bi bi-clock-fill me-1"></i>
                        {{ $stats['pending_ads'] }} Pending Review
                    </div>
                @else
                    <div class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        All Reviewed
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stats-card">
                <div class="stat-icon icon-purple">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
                <div class="mb-3">
                    <h6 class="text-uppercase text-muted fw-bold small mb-1">Community Posts</h6>
                    <h2 class="display-5 fw-bold mb-0" style="color: #1f2937;">{{ $stats['total_posts'] }}</h2>
                </div>
                @if($stats['pending_posts'] > 0)
                    <div class="badge bg-warning bg-opacity-10 text-warning px-2 py-1">
                        <i class="bi bi-clock-fill me-1"></i>
                        {{ $stats['pending_posts'] }} Pending Review
                    </div>
                @else
                    <div class="badge bg-success bg-opacity-10 text-success px-2 py-1">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        All Reviewed
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="stats-card">
                <div class="stat-icon icon-orange">
                    <i class="bi bi-database-fill"></i>
                </div>
                <div class="mb-3">
                    <h6 class="text-uppercase text-muted fw-bold small mb-1">Total Datasets</h6>
                    <h2 class="display-5 fw-bold mb-0" style="color: #1f2937;">{{ $stats['total_datasets'] }}</h2>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-file-earmark-arrow-up me-1"></i>
                    Research Resources
                </div>
            </div>
        </div>
    </div>

    <!-- Management Grid -->
    <h4 class="fw-bold mb-4" style="color: #059669;">
        <i class="bi bi-gear-fill me-2"></i>System Management
    </h4>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.users.index') }}" class="management-card">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-person-gear display-4" style="color: #3b82f6;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">User Management</h5>
                    <p class="text-muted small mb-0">View, search, and manage all registered users</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.ads.index') }}" class="management-card">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-images display-4" style="color: #10b981;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Advertisements</h5>
                    <p class="text-muted small mb-0">Approve, reject, and manage platform ads</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.community.index') }}" class="management-card">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-chat-square-text display-4" style="color: #8b5cf6;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Community Posts</h5>
                    <p class="text-muted small mb-0">Moderate forum discussions and user posts</p>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('admin.datasets.index') }}" class="management-card">
                <div class="text-center">
                    <div class="mb-3">
                        <i class="bi bi-hdd-network display-4" style="color: #f59e0b;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Dataset Library</h5>
                    <p class="text-muted small mb-0">Manage uploaded research datasets</p>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
