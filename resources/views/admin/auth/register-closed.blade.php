@extends('layouts.app')

@section('title', 'Registration Closed - Admin')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<div class="container py-5 min-vh-100 d-flex align-items-center justify-content-center">
    <div class="col-md-5 text-center">
        <div class="mb-4">
            <i class="bi bi-shield-lock-fill text-danger" style="font-size: 5rem;"></i>
        </div>
        <h2 class="fw-bold mb-3">Registration Closed</h2>
        <p class="text-muted mb-4 lead">
            The maximum number of administrator accounts (2) has been reached.<br>
            Please contact an existing administrator if you need access.
        </p>
        <a href="{{ route('admin.login') }}" class="btn btn-dark px-4 py-2 rounded-3 fw-bold">
            <i class="bi bi-arrow-left me-2"></i> Return to Login
        </a>
    </div>
</div>
@endsection
