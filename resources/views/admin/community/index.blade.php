@extends('layouts.app')

@section('title', 'Community Moderation - Admin')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Community Moderation</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Community Posts</li>
                </ol>
            </nav>
        </div>
        <div class="bg-white px-3 py-2 rounded border">
            <span class="fw-bold text-success">{{ $posts->where('status', 'approved')->count() }}</span> <span class="text-muted">Approved</span>
            <span class="mx-2 text-muted">|</span>
            <span class="fw-bold text-warning">{{ $posts->where('status', 'pending')->count() }}</span> <span class="text-muted">Pending</span>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill px-4" id="pills-pending-tab" data-bs-toggle="pill" data-bs-target="#pills-pending" type="button" role="tab" aria-selected="true">
                Pending Approval <span class="badge bg-warning text-dark ms-2">{{ $posts->where('status', 'pending')->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" id="pills-approved-tab" data-bs-toggle="pill" data-bs-target="#pills-approved" type="button" role="tab" aria-selected="false">
                Approved <span class="badge bg-success ms-2">{{ $posts->where('status', 'approved')->count() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill px-4" id="pills-all-tab" data-bs-toggle="pill" data-bs-target="#pills-all" type="button" role="tab" aria-selected="false">
                All Posts
            </button>
        </li>
    </ul>

    <div class="tab-content" id="pills-tabContent">
        <!-- PENDING POSTS TAB -->
        <div class="tab-pane fade show active" id="pills-pending" role="tabpanel">
            <div class="row g-4">
                @forelse($posts->where('status', 'pending') as $post)
                    <div class="col-md-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title fw-bold text-dark mb-0">{{ Str::limit($post->title, 50) }}</h5>
                                    <span class="badge bg-warning text-dark border">Pending</span>
                                </div>
                                <p class="card-text text-muted small bg-light p-3 rounded-3" style="min-height: 60px;">
                                    {{ Str::limit($post->body, 150) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-3 text-muted small">
                                    <span><i class="bi bi-person me-1"></i> {{ $post->user->name }}</span>
                                    <span><i class="bi bi-clock me-1"></i> {{ $post->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="d-flex gap-2">
                                    <form action="{{ route('admin.community.updateStatus', $post) }}" method="POST" class="w-50">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button class="btn btn-success w-100 fw-semibold btn-sm py-2">
                                            <i class="bi bi-check-lg me-1"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.community.updateStatus', $post) }}" method="POST" class="w-50">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button class="btn btn-outline-danger w-100 fw-semibold btn-sm py-2">Reject</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="text-muted">No pending posts found.</div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- APPROVED POSTS TAB -->
        <div class="tab-pane fade" id="pills-approved" role="tabpanel">
            <div class="table-responsive bg-white rounded-4 shadow-sm p-4">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Title / Content</th>
                            <th>Author</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts->where('status', 'approved') as $post)
                            <tr>
                                <td style="width: 50%;">
                                    <div class="fw-bold">{{ Str::limit($post->title, 60) }}</div>
                                    <div class="small text-muted">{{ Str::limit($post->body, 80) }}</div>
                                </td>
                                <td>{{ $post->user->name }}</td>
                                <td>{{ $post->created_at->format('M d, Y') }}</td>
                                <td><span class="badge bg-success-subtle text-success border">Approved</span></td>
                                <td>
                                    <form action="{{ route('admin.community.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ALL POSTS TAB -->
        <div class="tab-pane fade" id="pills-all" role="tabpanel">
            <div class="table-responsive bg-white rounded-4 shadow-sm p-4">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Author</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr>
                                <td>#{{ $post->id }}</td>
                                <td>{{ Str::limit($post->title, 40) }}</td>
                                <td>
                                    @if($post->status == 'approved') <span class="badge bg-success">Approved</span>
                                    @elseif($post->status == 'pending') <span class="badge bg-warning text-dark">Pending</span>
                                    @else <span class="badge bg-danger">Rejected</span>
                                    @endif
                                </td>
                                <td>{{ $post->user->name }}</td>
                                <td>{{ $post->created_at->format('M d, Y') }}</td>
                                <td>
                                    <form action="{{ route('admin.community.destroy', $post) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this post?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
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
