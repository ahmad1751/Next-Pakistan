@extends('layouts.app')

@section('title', 'Dataset Management - Admin')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Dataset Management</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Datasets</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.datasets.create') }}" class="btn btn-warning text-dark fw-bold px-4">
            <i class="bi bi-plus-lg me-1"></i> Upload Dataset
        </a>
    </div>

    @if(session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3 text-secondary text-uppercase small fw-bold">Title / Description</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Category</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Uploaded By</th>
                        <th class="py-3 text-secondary text-uppercase small fw-bold">Date</th>
                        <th class="pe-4 py-3 text-end text-secondary text-uppercase small fw-bold">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($datasets as $dataset)
                        <tr>
                            <td class="ps-4 py-3" style="min-width: 250px;">
                                <div class="fw-bold text-dark mb-1">{{ $dataset->title }}</div>
                                <div class="small text-muted text-truncate" style="max-width: 300px;">
                                    {{ $dataset->description ?? 'No description' }}
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="badge bg-light text-dark border">{{ $dataset->category }}</span>
                            </td>
                            <td class="py-3">
                                <span class="d-flex align-items-center">
                                    <i class="bi bi-person-circle text-muted me-2"></i>
                                    {{ $dataset->user->name ?? 'Admin' }}
                                </span>
                            </td>
                            <td class="py-3 text-muted small">
                                {{ $dataset->created_at->format('M d, Y') }}
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="#" class="btn btn-sm btn-outline-primary"><i class="bi bi-download"></i></a>
                                    <form action="{{ route('admin.datasets.destroy', $dataset) }}" method="POST" onsubmit="return confirm('Delete this dataset?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No datasets found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
