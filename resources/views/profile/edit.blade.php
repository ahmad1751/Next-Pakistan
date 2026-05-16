@extends('layouts.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<style>
    :root {
        --student-primary: #10b981;    /* Emerald 500 */
        --student-hover: #059669;      /* Emerald 600 */
        --student-bg: #f8fafc;         /* Slate 50 - Very subtle off-white */
        --card-border: #e2e8f0;        /* Slate 200 */
        --icon-bg: #ecfdf5;            /* Emerald 50 */
        --icon-color: #059669;         /* Emerald 600 */
        --text-main: #1e293b;
        --text-muted: #64748b;
    }

    body {
        background-color: var(--student-bg);
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--text-main);
    }

    .profile-page-wrapper {
        background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.05), transparent);
        min-height: 100vh;
        padding: 3rem 1.25rem;
    }

    .profile-card {
        background: #ffffff;
        border-radius: 1.25rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
        max-width: 720px;
        margin: 0 auto;
        border: 1px solid var(--card-border);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .profile-header {
        background: white; /* Clean white header */
        padding: 3.5rem 2.5rem;
        text-align: center;
        color: var(--text-main);
        position: relative;
        border-bottom: 1px solid var(--card-border);
    }

    .profile-avatar-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 1.25rem;
    }

    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%; /* Circle avatar */
        background: var(--icon-bg);
        color: var(--icon-color);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px solid white;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        font-size: 2.5rem;
    }

    .profile-header h2 {
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 0.5rem;
        font-size: 1.75rem;
        color: var(--text-main);
    }

    .role-badge {
        display: inline-block;
        background: var(--icon-bg);
        color: var(--student-primary);
        padding: 0.375rem 1rem;
        border-radius: 2rem;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: capitalize;
        letter-spacing: 0.025em;
    }

    .profile-body {
        padding: 3rem 2.5rem;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 1.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid var(--card-border);
        letter-spacing: -0.5px;
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-main);
        margin-bottom: 0.625rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label i {
        color: var(--text-muted);
        font-size: 1.125rem;
    }

    .form-control {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.875rem 1rem;
        font-size: 0.9375rem;
        color: var(--text-main);
        transition: all 0.3s ease;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .form-control:focus {
        border-color: var(--student-primary);
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        outline: none;
        background-color: #ffffff;
    }

    .form-control::placeholder {
        color: #94a3b8;
    }

    .btn-update {
        background: var(--student-primary);
        color: white;
        border: none;
        border-radius: 0.75rem;
        padding: 1rem;
        font-weight: 600;
        font-size: 1rem;
        width: 100%;
        margin-top: 1.25rem;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        letter-spacing: 0.025em;
    }

    .btn-update:hover {
        background: var(--student-hover);
        box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .btn-update:active {
        transform: translateY(0px);
    }

    .alert-success {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        font-weight: 500;
        font-size: 0.9375rem;
    }

    .alert-success i {
        font-size: 1.25rem;
        margin-right: 0.75rem;
    }

    .invalid-feedback {
        display: block;
        color: #dc2626;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .form-control.is-invalid {
        border-color: #dc2626;
    }

    @media (max-width: 768px) {
        .profile-body { 
            padding: 2rem 1.5rem; 
        }
        .profile-header {
            padding: 2.5rem 1.5rem;
        }
        .profile-card { 
            border-radius: 0; 
            box-shadow: none;
        }
        .profile-page-wrapper { 
            padding: 0; 
        }
    }
</style>

<div class="profile-page-wrapper">
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar-wrapper">
                    <div class="profile-avatar">
                        <i class="bi bi-person-fill" style="color: var(--student-primary); font-size: 3.5rem;"></i>
                    </div>
                </div>
                <h2>{{ $user->name }}</h2>
                <span class="role-badge">{{ $user->role }}</span>
            </div>

            <div class="profile-body">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <h3 class="section-title">Personal Information</h3>

                    <!-- Profile Photo -->
                    <div class="form-group mb-4">
                        <label class="form-label" for="profile_photo">
                            <i class="bi bi-camera"></i>
                            Profile Photo
                        </label>
                        <div class="flex items-center gap-4">
                            <div class="w-16 h-16 rounded-full overflow-hidden border border-gray-200">
                                <img id="profile_photo_preview" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" class="w-full h-full object-cover">
                            </div>
                            <input type="file" name="profile_photo" id="profile_photo" class="form-control text-sm" onchange="previewImage(this, 'profile_photo_preview')">
                        </div>
                        @error('profile_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cover Photo -->
                    <div class="form-group mb-4">
                        <label class="form-label" for="cover_photo">
                            <i class="bi bi-image"></i>
                            Cover Photo
                        </label>
                        <div class="mb-2">
                            <img id="cover_photo_preview" src="{{ $user->cover_photo_url }}" alt="Cover Photo" class="w-full h-32 object-cover rounded-xl border border-gray-200 {{ $user->cover_photo_path ? '' : 'hidden' }}">
                            @if(!$user->cover_photo_path)
                                <div id="cover_photo_placeholder" class="w-full h-32 bg-gray-100 rounded-xl border border-dashed border-gray-300 flex items-center justify-center text-gray-400">
                                    <i class="bi bi-image text-2xl"></i>
                                </div>
                            @endif
                        </div>
                        <input type="file" name="cover_photo" id="cover_photo" class="form-control text-sm" onchange="previewImage(this, 'cover_photo_preview', 'cover_photo_placeholder')">
                         @error('cover_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="bi bi-person"></i>
                            Full Name
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i>
                            Email Address
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="phone" class="form-label">
                            <i class="bi bi-telephone"></i>
                            Phone Number
                        </label>
                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+92 (300) 000-0000">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label for="bio" class="form-label">
                            <i class="bi bi-file-text"></i>
                            Bio
                        </label>
                        <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="4" placeholder="Brief description for your profile...">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <h3 class="section-title" style="margin-top: 2.5rem;">Security</h3>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="password" class="form-label">
                                <i class="bi bi-lock"></i>
                                New Password
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="Leave blank to keep current">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 form-group">
                            <label for="password_confirmation" class="form-label">
                                <i class="bi bi-shield-check"></i>
                                Confirm Password
                            </label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                        </div>
                    </div>

                    <button type="submit" class="btn-update">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input, previewId, placeholderId = null) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById(previewId);
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                
                if (placeholderId) {
                    const placeholder = document.getElementById(placeholderId);
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection