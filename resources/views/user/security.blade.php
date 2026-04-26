@extends('layouts.app')

@section('title', 'Security Settings - PLV Website')

@section('content')

<section class="user-security-page-header">
    <h1 class="user-security-page-title">Security Settings</h1>
    <p class="user-security-page-subtitle">
        Stay updated on your account security and recent active sessions.
    </p>
</section>

<div class="user-security-content">

    <div class="user-security-card">
        <div class="user-security-card-header">
            <h2><i class="fas fa-key"></i> Change Password</h2>
        </div>

        <div class="user-security-card-body">
            <form method="POST" action="{{ route('security.password.update') }}" class="user-security-form" id="passwordForm" novalidate>
                @csrf
                @method('PUT')

               <div class="user-security-form-group">
                    <label for="currentPassword">Current Password</label>
                    <div class="user-security-password-input-group">
                        <input
                            type="password"
                            id="currentPassword"
                            name="current_password"
                            class="user-security-form-control @error('current_password') error @enderror"
                            placeholder="Password"
                            value="{{ old('current_password') }}"
                            required
                        >
                    </div>
                    <span id="currentPasswordFeedback" class="user-security-error-message user-security-hidden-feedback"></span>
                    @error('current_password')
                        <span class="user-security-error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="user-security-form-group">
                    <label for="newPassword">New Password</label>
                    <div class="user-security-password-input-group">
                        <input
                            type="password"
                            id="newPassword"
                            name="password"
                            class="user-security-form-control @error('password') error @enderror"
                            placeholder="Password"
                            value="{{ old('password') }}"
                            required
                        >
                    </div>
                    @error('password')
                        <span class="user-security-error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="user-security-form-group">
                    <label for="confirmPassword">Confirm New Password</label>
                    <div class="user-security-password-input-group">
                        <input
                            type="password"
                            id="confirmPassword"
                            name="password_confirmation"
                            class="user-security-form-control @error('password_confirmation') error @enderror"
                            placeholder="Password"
                            value="{{ old('password_confirmation') }}"
                            required
                        >
                    </div>
                </div>

                <div class="user-security-form-actions">
                    <button type="submit" class="user-security-btn user-security-btn-dark">Update Password</button>
                </div>
            </form>
        </div>
    </div>

    <div class="user-security-card">
        <div class="user-security-card-header">
            <h2><i class="fas fa-history"></i> Login History</h2>
        </div>

        <div class="user-security-card-body">
            <div class="user-security-table-responsive">
                <table class="user-security-login-history-table">
                    <thead>
                        <tr>
                            <th>Date & Time</th>
                            <th>Device</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($loginHistories as $history)
                            <tr>
                                <td>{{ $history->logged_in_at ? $history->logged_in_at->format('M d, Y, h:i A') : 'N/A' }}</td>
                                <td>{{ $history->device ?? 'Unknown Device' }}</td>
                                <td>
                                    @if($history->status === 'success')
                                        <span class="user-security-status-badge user-security-status-success">Success</span>
                                    @elseif($history->status === 'failed')
                                        <span class="user-security-status-badge user-security-status-failed">Failed</span>
                                    @elseif($history->status === 'password_changed')
                                        <span class="user-security-status-badge user-security-status-success">Password Changed</span>
                                    @else
                                        <span class="user-security-status-badge user-security-status-failed">{{ ucfirst($history->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="user-security-empty-history-cell">No login history available yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if ($loginHistories->hasPages())
            <div class="user-security-pagination-wrapper">
                {{ $loginHistories->links() }}
            </div>
        @endif
    </div>

</div>

@if(session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: @json(session('success')),
        confirmButtonColor: '#16a34a'
    });
</script>
@endif

@if($errors->any())
<script>
    Swal.fire({
        icon: 'error',
        title: 'Password update failed',
        html: `{!! implode('', $errors->all('<div class="user-form-error-item">• :message</div>')) !!}`,
        confirmButtonColor: '#dc2626'
    });
</script>
@endif

<script>
    let currentPasswordValid = false;
    let currentPasswordChecked = false;

    const passwordForm = document.getElementById('passwordForm');
    const currentPassword = document.getElementById('currentPassword');
    const newPassword = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmPassword');
    const currentPasswordFeedback = document.getElementById('currentPasswordFeedback');

    async function checkCurrentPasswordLive() {
        const value = currentPassword.value.trim();

        currentPasswordChecked = false;
        currentPasswordValid = false;
        currentPassword.classList.remove('error');
        currentPasswordFeedback.style.display = 'none';
        currentPasswordFeedback.textContent = '';

        if (!value) {
            return;
        }

        try {
            const response = await fetch("{{ route('security.password.check') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    current_password: value
                })
            });

            const data = await response.json();

            currentPasswordChecked = true;

            if (data.valid) {
                currentPasswordValid = true;
                currentPassword.classList.remove('error');
                currentPasswordFeedback.style.display = 'none';
                currentPasswordFeedback.textContent = '';
            } else {
                currentPasswordValid = false;
                currentPassword.classList.add('error');
                currentPasswordFeedback.textContent = 'Current password does not match your account.';
                currentPasswordFeedback.style.display = 'block';
            }
        } catch (error) {
            currentPasswordValid = false;
            currentPasswordChecked = true;
            currentPassword.classList.add('error');
            currentPasswordFeedback.textContent = 'Unable to verify current password right now.';
            currentPasswordFeedback.style.display = 'block';
        }
    }

    currentPassword.addEventListener('blur', checkCurrentPasswordLive);

    currentPassword.addEventListener('input', function () {
        currentPasswordChecked = false;
        currentPasswordValid = false;
        currentPassword.classList.remove('error');
        currentPasswordFeedback.style.display = 'none';
        currentPasswordFeedback.textContent = '';
    });

    passwordForm.addEventListener('submit', async function (e) {
        let errors = [];

        if (!currentPassword.value.trim()) {
            errors.push('Current password is required.');
        }

        if (!newPassword.value.trim()) {
            errors.push('New password is required.');
        } else {
            if (newPassword.value.length < 8) {
                errors.push('New password must be at least 8 characters.');
            }
            if (newPassword.value.length > 20) {
                errors.push('New password must not exceed 20 characters.');
            }
        }

        if (!confirmPassword.value.trim()) {
            errors.push('Confirm new password is required.');
        } else if (newPassword.value !== confirmPassword.value) {
            errors.push('Confirm new password must match the new password.');
        }

        if (currentPassword.value && newPassword.value && currentPassword.value === newPassword.value) {
            errors.push('New password must be different from your current password.');
        }

        if (errors.length > 0) {
            e.preventDefault();

            Swal.fire({
                icon: 'error',
                title: 'Please check your input',
                html: errors.map(error => `<div class="user-form-error-item">• ${error}</div>`).join(''),
                confirmButtonColor: '#dc2626'
            });

            return false;
        }

        if (currentPassword.value.trim()) {
            await checkCurrentPasswordLive();

            if (currentPasswordChecked && !currentPasswordValid) {
                e.preventDefault();

                Swal.fire({
                    icon: 'error',
                    title: 'Password update failed',
                    html: '<div class="user-form-error-item">• Current password does not match your account.</div>',
                    confirmButtonColor: '#dc2626'
                });

                return false;
            }
        }
    });
</script>

@endsection