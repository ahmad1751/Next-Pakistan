@extends('layouts.app')

@section('title', 'Ad Management - Admin')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body { 
        font-family: 'Plus Jakarta Sans', sans-serif; 
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        min-height: 100vh;
    }
    
    .page-header {
        background: white;
        border-radius: 20px;
        padding: 1.5rem 2rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        margin-bottom: 2rem;
        border: 1px solid #e5e7eb;
    }

    .ad-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }
    .ad-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: #10b981;
    }

    .nav-pills .nav-link {
        color: #4b5563;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 50rem;
        transition: all 0.2s;
    }
    .nav-pills .nav-link.active {
        background-color: #10b981;
        color: white;
        box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.4);
    }
    
    .badge-approved {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .badge-pending {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .badge-rejected {
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
</style>

<div class="container py-5">
    <!-- Header -->
    <div class="page-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <div class="bg-success bg-opacity-10 text-success p-3 rounded-4 me-3">
                <i class="bi bi-megaphone-fill fs-3"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-1" style="color: #059669;">Advertisement Management</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page" style="color: #059669;">Ads</li>
                    </ol>
                </nav>
            </div>
        </div>
        <div class="d-flex gap-3">
            <div class="bg-white border rounded-4 px-4 py-2 text-center">
                <div class="text-muted small text-uppercase fw-bold">Approved</div>
                <div class="fw-bold fs-4 text-success">{{ $ads->where('status', 'approved')->count() }}</div>
            </div>
            <div class="bg-white border rounded-4 px-4 py-2 text-center">
                <div class="text-muted small text-uppercase fw-bold">Pending</div>
                <div class="fw-bold fs-4 text-warning">{{ $ads->where('status', 'pending')->count() }}</div>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill fs-4 me-3 text-success"></i>
            <div>{{ session('status') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabs -->
    <ul class="nav nav-pills mb-4 justify-content-center bg-white p-2 rounded-pill shadow-sm d-inline-flex mx-auto w-auto" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-pending-tab" data-bs-toggle="pill" data-bs-target="#pills-pending" type="button" role="tab">
                Pending Approval <span class="badge bg-white text-dark ms-2 rounded-pill">{{ $ads->where('status', 'pending')->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-approved-tab" data-bs-toggle="pill" data-bs-target="#pills-approved" type="button" role="tab">
                Approved <span class="badge bg-success bg-opacity-25 text-success ms-2 rounded-pill border border-success border-opacity-25">{{ $ads->where('status', 'approved')->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-all-tab" data-bs-toggle="pill" data-bs-target="#pills-all" type="button" role="tab">
                All Ads
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <!-- PENDING ADS TAB -->
        <div class="tab-pane fade show active" id="pills-pending" role="tabpanel">
            <div class="row g-4">
                @forelse($ads->where('status', 'pending') as $ad)
                    <div class="col-md-6 col-lg-4">
                        <div class="ad-card">
                            <div class="position-relative">
                                @if($ad->image_path)
                                    <img src="{{ $ad->image_path }}" class="card-img-top" alt="{{ $ad->title }}" style="height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-gray-100 d-flex align-items-center justify-content-center" style="height: 220px; background-color: #f3f4f6;">
                                        <i class="bi bi-image text-muted fs-1 opacity-50"></i>
                                    </div>
                                @endif
                                <span class="position-absolute top-0 end-0 m-3 badge badge-pending shadow-sm px-3 py-2 rounded-pill fw-bold">
                                    <i class="bi bi-clock me-1"></i> Pending
                                </span>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-2">
                                    <span class="badge bg-gray-100 text-dark border px-2 py-1 rounded-md text-xs fw-bold">{{ $ad->category }}</span>
                                </div>
                                <h5 class="card-title fw-bold text-truncate mb-2">{{ $ad->title }}</h5>
                                <p class="card-text text-muted small mb-3" style="min-height: 40px;">{{ Str::limit($ad->description, 80) }}</p>
                                
                                <div class="d-flex align-items-center mb-4 pt-3 border-top">
                                    <div class="bg-green-100 text-success rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background-color: #dcfce7;">
                                        {{ substr($ad->user->name ?? 'O', 0, 1) }}
                                    </div>
                                    <small class="text-muted fw-bold">{{ $ad->user->name ?? 'Organization' }}</small>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <form action="{{ route('admin.ads.updateStatus', $ad) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="btn btn-success w-100 fw-bold py-2 rounded-3 shadow-sm hover-shadow">
                                            <i class="bi bi-check-lg me-1"></i> Approve Ad
                                        </button>
                                    </form>
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('admin.ads.updateStatus', $ad) }}" method="POST" class="w-50">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button class="btn btn-outline-danger w-100 fw-bold py-2 rounded-3">Reject</button>
                                        </form>
                                        <a href="{{ $ad->link }}" target="_blank" class="btn btn-outline-secondary w-50 fw-bold py-2 rounded-3">Preview</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center py-5 bg-white rounded-4 shadow-sm border border-success border-opacity-25" style="border-style: dashed !important;">
                            <i class="bi bi-check-circle-fill text-success display-1 opacity-25 mb-3"></i>
                            <h4 class="text-muted fw-bold">All Caught Up!</h4>
                            <p class="text-muted">No pending advertisements to review.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- APPROVED ADS TAB -->
        <div class="tab-pane fade" id="pills-approved" role="tabpanel">
            <div class="row g-4">
                @forelse($ads->where('status', 'approved') as $ad)
                    <div class="col-md-6 col-lg-4">
                        <div class="ad-card border-success border-opacity-25">
                            <div class="position-relative">
                                @if($ad->image_path)
                                    <img src="{{ $ad->image_path }}" class="card-img-top" alt="{{ $ad->title }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-gray-100 d-flex align-items-center justify-content-center" style="height: 200px; background-color: #f3f4f6;">
                                        <i class="bi bi-image text-muted fs-1 opacity-50"></i>
                                    </div>
                                @endif
                                <span class="position-absolute top-0 end-0 m-3 badge badge-approved shadow-sm px-3 py-2 rounded-pill fw-bold">
                                    <i class="bi bi-check-circle-fill me-1"></i> Approved
                                </span>
                            </div>
                            <div class="card-body p-4">
                                <h5 class="card-title fw-bold text-truncate">{{ $ad->title }}</h5>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">{{ $ad->user->name ?? 'Organization' }}</small>
                                    <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" onsubmit="return confirm('Delete this ad?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-trash me-1"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                     <div class="col-12 text-center py-5">
                        <div class="text-muted">No approved advertisements yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
        
        <!-- ALL ADS TAB -->
        <div class="tab-pane fade" id="pills-all" role="tabpanel">
             <div class="bg-white rounded-4 shadow-sm p-4 overflow-hidden border">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0 rounded-start ps-3">Ad Details</th>
                            <th class="border-0">User</th>
                            <th class="border-0">Status</th>
                            <th class="border-0 rounded-end text-end pe-3">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($ads as $ad)
                            <tr>
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        @if($ad->image_path)
                                            <img src="{{ $ad->image_path }}" class="rounded me-3" width="48" height="48" style="object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ Str::limit($ad->title, 40) }}</div>
                                            <div class="small text-muted">{{ $ad->category }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-bold text-dark">{{ $ad->user->name ?? 'Org' }}</div>
                                    <div class="small text-muted">{{ $ad->created_at->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    @if($ad->status == 'approved') 
                                        <span class="badge badge-approved px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                    @elseif($ad->status == 'pending') 
                                        <span class="badge badge-pending px-3 py-2 rounded-pill"><i class="bi bi-clock-fill me-1"></i> Pending</span>
                                    @else 
                                        <span class="badge badge-rejected px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> Rejected</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <form action="{{ route('admin.ads.destroy', $ad) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this ad?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger rounded-circle" style="width: 32px; height: 32px; padding: 0;"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
