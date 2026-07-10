@extends('layouts.app')

@section('title', 'Settings')

@push('styles')
<style>
    .settings-section {
        margin-bottom: 2rem;
    }
    .settings-section h5 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: var(--text-primary);
        font-size: 1rem;
    }
    .settings-card {
        padding: 1.5rem;
        border-radius: 14px;
        border: 1px solid var(--border-color);
        background: var(--bg-card);
    }
    .profile-photo-wrapper {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
    }
    .profile-photo-wrapper .photo-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--border-color);
        background: var(--bg-primary);
        flex-shrink: 0;
    }
    .profile-photo-wrapper .photo-actions {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .profile-photo-wrapper .photo-actions .btn {
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.82rem;
        padding: 0.4rem 1rem;
        cursor: pointer;
        transition: all 0.15s;
        font-family: 'Inter', sans-serif;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }
    .btn-upload-photo {
        background: var(--accent);
        color: white;
        border: none;
    }
    .btn-upload-photo:hover {
        background: #334155;
        color: white;
    }
    .btn-delete-photo {
        background: transparent;
        color: var(--danger);
        border: 1px solid var(--border-color);
    }
    .btn-delete-photo:hover {
        background: #FEF2F2;
        border-color: var(--danger);
    }
</style>
@endpush

@section('content')
<div class="animate-fade-in">
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="settings-section">
                <h5><i class="bi bi-person-circle me-2" style="color:var(--blue);"></i>Edit Profile</h5>
                <div class="settings-card">
                    <div id="profileLoading" class="text-center py-4">
                        <div class="loading-spinner mx-auto mb-2"></div>
                        <div style="color:var(--text-secondary);font-size:0.88rem;">Loading profile...</div>
                    </div>
                    <form id="profileForm" style="display:none;">
                        <div class="profile-photo-wrapper">
                            <img id="profilePhotoPreview" class="photo-preview" src="" alt="Profile photo">
                            <div class="photo-actions">
                                <button type="button" class="btn btn-upload-photo" id="uploadPhotoBtn">
                                    <i class="bi bi-camera"></i> Upload Photo
                                </button>
                                <button type="button" class="btn btn-delete-photo" id="deletePhotoBtn" style="display:none;">
                                    <i class="bi bi-trash"></i> Remove Photo
                                </button>
                                <input type="file" id="photoInput" accept="image/jpg,image/jpeg,image/png,image/webp" style="display:none;">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="profileName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="profileEmail" required>
                        </div>
                        <button type="submit" class="btn" style="background:var(--accent);color:white;border-radius:10px;font-weight:600;padding:0.5rem 1.5rem;">
                            <i class="bi bi-check-lg"></i> Save Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="settings-section">
                <h5><i class="bi bi-shield-lock me-2" style="color:var(--success);"></i>Change Password</h5>
                <div class="settings-card">
                    <form id="passwordForm">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="currentPassword" required autocomplete="current-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" class="form-control" id="newPassword" required minlength="8" autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="newPasswordConfirmation" required autocomplete="new-password">
                        </div>
                        <button type="submit" class="btn" style="background:var(--accent);color:white;border-radius:10px;font-weight:600;padding:0.5rem 1.5rem;">
                            <i class="bi bi-check-lg"></i> Update Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        loadProfile();

        document.getElementById('profileForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('profileName').value.trim();
            const email = document.getElementById('profileEmail').value.trim();
            if (!name || !email) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Name and email are required' });
                return;
            }
            const btn = this.querySelector('button[type="submit"]');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="loading-spinner" style="width:18px;height:18px;border-width:2px;"></span> Saving...';
            axios.put('/api/settings/profile', { name, email })
                .then(() => {
                    Swal.fire({ icon: 'success', title: 'Profile updated!', timer: 1500, showConfirmButton: false });
                })
                .catch(error => {
                    const msg = error.response?.data?.errors ? Object.values(error.response.data.errors).flat().join(', ') : 'Failed to update profile';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                });
        });

        document.getElementById('passwordForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const current_password = document.getElementById('currentPassword').value;
            const password = document.getElementById('newPassword').value;
            const password_confirmation = document.getElementById('newPasswordConfirmation').value;
            if (!current_password) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Current password is required' });
                return;
            }
            if (password.length < 8) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'New password must be at least 8 characters' });
                return;
            }
            if (password !== password_confirmation) {
                Swal.fire({ icon: 'error', title: 'Validation Error', text: 'Passwords do not match' });
                return;
            }
            const btn = this.querySelector('button[type="submit"]');
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="loading-spinner" style="width:18px;height:18px;border-width:2px;"></span> Updating...';
            axios.put('/api/settings/password', { current_password, password, password_confirmation })
                .then(() => {
                    Swal.fire({ icon: 'success', title: 'Password updated!', timer: 1500, showConfirmButton: false });
                    document.getElementById('passwordForm').reset();
                })
                .catch(error => {
                    const msg = error.response?.data?.errors ? Object.values(error.response.data.errors).flat().join(', ') : 'Failed to update password';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                })
                .finally(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                });
        });

        // Photo upload
        document.getElementById('uploadPhotoBtn').addEventListener('click', function() {
            document.getElementById('photoInput').click();
        });

        document.getElementById('photoInput').addEventListener('change', function(e) {
            if (!this.files || !this.files[0]) return;
            const file = this.files[0];
            const validTypes = ['image/jpg', 'image/jpeg', 'image/png', 'image/webp'];
            if (!validTypes.includes(file.type)) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Image format must be JPG, JPEG, PNG, or WEBP' });
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Maximum file size is 2 MB' });
                return;
            }
            const formData = new FormData();
            formData.append('photo', file);
            axios.post('/api/settings/profile/photo', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
                .then(function(response) {
                    document.getElementById('profilePhotoPreview').src = response.data.profile_photo_url;
                    document.getElementById('deletePhotoBtn').style.display = '';
                    Swal.fire({ icon: 'success', title: 'Photo updated!', timer: 1500, showConfirmButton: false });
                })
                .catch(function(error) {
                    const msg = error.response?.data?.message || 'Failed to upload photo';
                    Swal.fire({ icon: 'error', title: 'Error', text: msg });
                });
        });

        document.getElementById('deletePhotoBtn').addEventListener('click', function() {
            Swal.fire({
                title: 'Remove photo?',
                text: 'Your profile photo will be removed',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#EF4444',
                cancelButtonColor: '#6B7280',
                confirmButtonText: 'Yes, remove it',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then(function(result) {
                if (result.isConfirmed) {
                    axios.delete('/api/settings/profile/photo')
                        .then(function() {
                            document.getElementById('profilePhotoPreview').src = '/default-avatar.svg';
                            document.getElementById('deletePhotoBtn').style.display = 'none';
                            Swal.fire({ icon: 'success', title: 'Photo removed!', timer: 1500, showConfirmButton: false });
                        })
                        .catch(function() {
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to remove photo' });
                        });
                }
            });
        });
    });

    function loadProfile() {
        axios.get('/api/settings/profile')
            .then(response => {
                const user = response.data;
                document.getElementById('profileName').value = user.name || '';
                document.getElementById('profileEmail').value = user.email || '';
                    document.getElementById('profilePhotoPreview').src = user.profile_photo_url || '/default-avatar.svg';
                if (user.profile_photo) {
                    document.getElementById('deletePhotoBtn').style.display = '';
                }
                document.getElementById('profileLoading').style.display = 'none';
                document.getElementById('profileForm').style.display = '';
            })
            .catch(error => {
                document.getElementById('profileLoading').innerHTML = `
                    <i class="bi bi-exclamation-triangle" style="font-size:2rem;color:var(--danger);"></i>
                    <h6 style="color:var(--text-secondary);font-weight:600;margin-top:0.5rem;">Failed to load profile</h6>
                    <button class="btn btn-sm mt-2" onclick="loadProfile()" style="background:var(--accent);color:white;border-radius:8px;">Try Again</button>
                `;
            });
    }
</script>
@endpush
