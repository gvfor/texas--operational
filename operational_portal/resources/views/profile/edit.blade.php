@extends('layouts.admin')

@section('title', 'My Profile')

@push('page-styles')
<style>
    .profile-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border: none;
        margin-bottom: 24px;
        overflow: hidden;
    }

    .profile-header {
        padding: 24px;
        border-bottom: 1px solid #f0f0f0;
        background: #fafbfc;
    }

    .profile-header h4 {
        margin: 0;
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
    }

    .profile-body {
        padding: 24px;
    }

    .avatar-wrapper {
        position: relative;
        width: 120px;
        height: 120px;
        margin-bottom: 20px;
    }

    .avatar-preview {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    }

    .avatar-upload-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        background: #886CC0;
        color: #fff;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(136, 108, 192, 0.4);
        transition: all 0.2s;
    }

    .avatar-upload-btn:hover {
        background: #7155a5;
        transform: scale(1.05);
    }

    .avatar-upload-btn i {
        font-size: 14px;
    }

    .form-group label {
        font-weight: 500;
        color: #4b5563;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .form-control {
        border-radius: 8px;
        padding: 10px 14px;
        border: 1px solid #d1d5db;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: #886CC0;
        box-shadow: 0 0 0 3px rgba(136, 108, 192, 0.1);
    }

    .btn-save {
        background: linear-gradient(135deg, #886CC0 0%, #a78bfa 100%);
        border: none;
        color: #fff;
        padding: 10px 24px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(136, 108, 192, 0.3);
        color: #fff;
    }

    .alert {
        border-radius: 8px;
        border: none;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> Please fix the errors below.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Profile Information -->
    <div class="col-lg-6">
        <div class="profile-card">
            <div class="profile-header">
                <h4><i class="fas fa-user-edit me-2" style="color: #886CC0;"></i> Profile Settings</h4>
            </div>
            <div class="profile-body">
                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="text-center mb-4 d-flex flex-column align-items-center">
                        <div class="avatar-wrapper">
                            <img src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('admin/images/user.jpg') }}" alt="Profile Avatar" class="avatar-preview" id="avatarPreview">
                            <label for="avatarInput" class="avatar-upload-btn">
                                <i class="fas fa-camera"></i>
                            </label>
                            <input type="file" id="avatarInput" name="avatar" class="d-none" accept="image/*" onchange="previewImage(this)">
                        </div>
                        <small class="text-muted">Allowed JPG, GIF or PNG. Max size of 2MB</small>
                        @error('avatar')
                            <span class="text-danger small mt-1">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="name">Full Name</label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="email">Email Address <small class="text-muted">(Cannot be changed)</small></label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" readonly style="background-color: #f3f4f6; cursor: not-allowed;">
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Password Settings -->
    <div class="col-lg-6">
        <div class="profile-card">
            <div class="profile-header">
                <h4><i class="fas fa-lock me-2" style="color: #886CC0;"></i> Change Password</h4>
            </div>
            <div class="profile-body">
                <form action="{{ route('profile.password.update') }}" method="POST">
                    @csrf

                    <div class="alert alert-warning" style="background:#fff3cd; color:#856404; font-size:13px; padding: 12px; margin-bottom: 20px;">
                        <i class="fas fa-info-circle me-1"></i> <strong>Note:</strong> You will be automatically logged out after changing your password.
                    </div>

                    <div class="form-group mb-3">
                        <label for="current_password">Current Password</label>
                        <input type="password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="password">New Password</label>
                        <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-4">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-key me-1"></i> Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                document.getElementById('avatarPreview').src = e.target.result;
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
