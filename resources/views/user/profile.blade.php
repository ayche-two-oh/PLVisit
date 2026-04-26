@extends('layouts.app')

@section('title', 'Profile - PLV Website')

@section('content')
@php
    $fullName = trim(Auth::user()->name ?? '');
    $nameParts = preg_split('/\s+/', $fullName);

    $lastName = count($nameParts) > 1 ? array_pop($nameParts) : '';
    $firstName = implode(' ', $nameParts);
@endphp

<section class="user-profile-page-header">
    <h1 class="user-profile-page-title">My Profile</h1>
</section>

<div class="user-profile-layout-grid">

    <div class="user-profile-main-content">
        
        <div class="user-profile-glass-card user-profile-banner-card">
            <div class="user-profile-cover-bg"></div>
            
            <div class="user-profile-banner-content">
                <div class="user-profile-banner-top">
                    <div class="user-profile-avatar-container">
                        <label for="avatarInput" class="user-profile-change-avatar-btn" title="Change Profile Picture">
                            <i class="fas fa-camera"></i>
                        </label>

                        <img 
                            src="{{ Auth::user()->avatar ? asset('storage/avatar/' . Auth::user()->avatar) : asset('uploads/default-avatar.png') }}" 
                            alt="Profile Image" 
                            class="user-profile-avatar"
                        />
                    </div>
                    <span class="user-profile-role-badge">User</span>
                </div>

                <div class="user-profile-identity">
                    <h2 class="user-profile-name-display">{{ Auth::user()->name ?? 'Jay Cole' }}</h2>
                    <p class="user-profile-email-display"><i class="far fa-envelope"></i> {{ Auth::user()->email ?? 'mamamo@gmail.com' }}</p>
                </div>
            </div>
        </div>

        <div class="user-profile-glass-card user-profile-account-info-card">
            <div class="user-profile-card-header-flex">
                <h3 class="user-profile-card-title">Account Information</h3>
                </div>

            <form class="user-profile-modern-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                @method('PATCH')

                <div class="user-profile-picture-upload-section">
                    <h4 class="user-profile-section-subtitle"><i class="fas fa-image"></i> Upload Profile Picture</h4>
                    <input type="file" id="avatarInput" name="avatar" accept="image/*" class="user-profile-file-input">
                </div>

                <div class="user-profile-form-grid-2-col">
                    <div class="user-profile-form-group">
                        <label for="first_name"><i class="far fa-user"></i> First Name</label>
                        <input type="text" id="first_name" name="first_name"
                                value="{{ old('first_name', $firstName) }}"
                                class="user-profile-form-control" placeholder="Jane">
                    </div>

                    <div class="user-profile-form-group">
                        <label for="last_name"><i class="far fa-user"></i> Last Name</label>
                        <input type="text" id="last_name" name="last_name"
                                value="{{ old('last_name', $lastName) }}"
                                class="user-profile-form-control" placeholder="Doe">
                    </div>

                    <div class="user-profile-form-group">
                        <label for="email"><i class="far fa-envelope"></i> Email Address</label>
                        <input type="email" id="email" name="email"
                                value="{{ old('email', Auth::user()->email) }}"
                                class="user-profile-form-control" placeholder="jane.doe@student.plv.edu">
                        @error('email')
                            <span class="user-profile-error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="user-profile-form-group">
                        <label for="phone"><i class="fas fa-phone-alt"></i> Phone Number</label>
                        <input type="text" id="phone" name="phone"
                                value="{{ old('phone', Auth::user()->phone_number) }}"
                                class="user-profile-form-control"
                                placeholder="09XXXXXXXXX"
                                maxlength="11"
                                inputmode="numeric"
                                pattern="[0-9]*">
                    </div>
                </div>

                <div class="user-profile-form-actions">
                    <button type="submit" class="user-profile-save-button">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="user-profile-sidebar">
        <div class="user-profile-glass-card user-profile-recent-activity-card">
            
            <div class="user-profile-card-header-flex user-profile-recent-header">
                <h3 class="user-profile-recent-card-title user-profile-recent-title-small">
                    <i class="far fa-clock user-profile-recent-title-icon"></i> Recent Activity
                </h3>
            </div>

            <div class="user-profile-activity-timeline">
                @forelse($activities as $activity)
                    @php
                        $titleLower = strtolower((string) ($activity->title ?? ''));
                        $activityIcon = 'fa-bell';
                        if (str_contains($titleLower, 'visitation') || str_contains($titleLower, 'visit')) {
                            $activityIcon = 'fa-calendar-check';
                        } elseif (str_contains($titleLower, 'avatar') || str_contains($titleLower, 'picture') || str_contains($titleLower, 'photo')) {
                            $activityIcon = 'fa-camera';
                        } elseif (str_contains($titleLower, 'profile')) {
                            $activityIcon = 'fa-user-edit';
                        } elseif (str_contains($titleLower, 'password') || str_contains($titleLower, 'security')) {
                            $activityIcon = 'fa-shield-alt';
                        }
                    @endphp
                    <div class="user-profile-timeline-item">
                        <div class="user-profile-timeline-icon-wrap" aria-hidden="true">
                            <i class="fas {{ $activityIcon }}"></i>
                        </div>
                        <div class="user-profile-timeline-content">
                            <h4>{{ $activity->title }}</h4>
                            <p>{{ $activity->description }}</p>
                            <span class="user-profile-timeline-time">{{ $activity->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="user-profile-timeline-item">
                        <div class="user-profile-timeline-icon-wrap" aria-hidden="true">
                            <i class="fas fa-stream"></i>
                        </div>
                        <div class="user-profile-timeline-content">
                            <h4>No recent activity</h4>
                            <p>Your recent actions will appear here.</p>
                            <span class="user-profile-timeline-time">—</span>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- Profile OTP Modal --}}
<div id="profileOtpModal" class="user-profile-otp-modal {{ session('show_profile_otp_modal') ? 'show' : '' }}">
    <div class="user-profile-otp-modal-overlay" onclick="closeProfileOtpModal()"></div>

    <div class="user-profile-otp-modal-content" role="dialog" aria-modal="true" aria-labelledby="profileOtpTitle">
        <div class="user-profile-otp-modal-header">
            <h2 id="profileOtpTitle" class="user-profile-otp-modal-title">Verify Your Email</h2>
            <button type="button" class="user-profile-otp-modal-close" onclick="closeProfileOtpModal()">&times;</button>
        </div>

        <div class="user-profile-otp-icon-container">
            <i class="far fa-envelope"></i>
        </div>

        <p class="user-profile-otp-modal-text">
            We sent a 6-digit verification code to<br>
            <strong>{{ session('pending_email') ?? Auth::user()->email }}</strong>
        </p>

        @if(session('otp_error'))
            <div class="user-profile-otp-alert user-profile-otp-alert-danger">
                {{ session('otp_error') }}
            </div>
        @endif

        @if($errors->has('otp_code'))
            <div class="user-profile-otp-alert user-profile-otp-alert-danger">
                {{ $errors->first('otp_code') }}
            </div>
        @endif

        <form action="{{ route('profile.verify.submit') }}" method="POST" id="otpForm" novalidate>
            @csrf
            <input type="hidden" name="otp_code" id="hidden_otp_code">

            <div class="user-profile-otp-input-group">
                <input type="text" class="user-profile-otp-digit" maxlength="1" inputmode="numeric" autocomplete="one-time-code">
                <input type="text" class="user-profile-otp-digit" maxlength="1" inputmode="numeric">
                <input type="text" class="user-profile-otp-digit" maxlength="1" inputmode="numeric">
                <input type="text" class="user-profile-otp-digit" maxlength="1" inputmode="numeric">
                <input type="text" class="user-profile-otp-digit" maxlength="1" inputmode="numeric">
                <input type="text" class="user-profile-otp-digit" maxlength="1" inputmode="numeric">
            </div>

            <div id="otpInlineError" class="user-profile-otp-inline-error"></div>

            <div class="user-profile-otp-modal-actions">
                <button type="submit" class="user-profile-otp-btn-verify">
                    Verify Email
                </button>
            </div>

            <div class="user-profile-otp-resend-text">
                Didn't receive the code?<br>
                <a href="{{ route('user.verify.resend') }}" class="user-profile-otp-resend-link">
                    <i class="fas fa-sync-alt"></i> Resend Code
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const avatarInput = document.getElementById('avatarInput');
    const modal = document.getElementById('profileOtpModal');
    const otpForm = document.getElementById('otpForm');
    const otpInputs = document.querySelectorAll('.user-profile-otp-digit');
    const hiddenOtpInput = document.getElementById('hidden_otp_code');
    const otpInlineError = document.getElementById('otpInlineError');

    // Image preview before upload
    if (avatarInput) {
        avatarInput.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    const avatar = document.querySelector('.user-profile-avatar');
                    if (avatar) {
                        avatar.src = e.target.result;
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // Auto fade alerts
    const alerts = document.querySelectorAll('.user-profile-fade-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 500);
        }, 3000);
    });

    function updateHiddenOtp() {
        let otpString = '';
        otpInputs.forEach(input => {
            otpString += input.value;
        });
        if (hiddenOtpInput) {
            hiddenOtpInput.value = otpString;
        }
        return otpString;
    }

    if (otpInputs.length > 0) {
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function (e) {
                e.target.value = e.target.value.replace(/[^0-9]/g, '').slice(0, 1);

                if (e.target.value !== '' && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }

                updateHiddenOtp();
                if (otpInlineError) otpInlineError.textContent = '';
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace') {
                    if (e.target.value === '' && index > 0) {
                        otpInputs[index - 1].focus();
                    } else {
                        e.target.value = '';
                    }
                }

                if (e.key === 'ArrowLeft' && index > 0) {
                    otpInputs[index - 1].focus();
                }

                if (e.key === 'ArrowRight' && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });

            input.addEventListener('paste', function (e) {
                e.preventDefault();
                const pastedData = (e.clipboardData.getData('text') || '')
                    .replace(/[^0-9]/g, '')
                    .slice(0, otpInputs.length);

                pastedData.split('').forEach((char, i) => {
                    otpInputs[i].value = char;
                });

                const nextIndex = pastedData.length >= otpInputs.length
                    ? otpInputs.length - 1
                    : pastedData.length;

                otpInputs[nextIndex].focus();
                updateHiddenOtp();
                if (otpInlineError) otpInlineError.textContent = '';
            });
        });

        if (modal && modal.classList.contains('show')) {
            document.body.classList.add('user-profile-modal-open');
            otpInputs[0].focus();
        }
    }

    if (otpForm) {
        otpForm.addEventListener('submit', function (e) {
            const otpCode = updateHiddenOtp();

            if (!/^\d{6}$/.test(otpCode)) {
                e.preventDefault();
                if (otpInlineError) {
                    otpInlineError.textContent = 'Please enter the complete 6-digit verification code.';
                }
                const firstEmpty = Array.from(otpInputs).find(input => !input.value);
                if (firstEmpty) firstEmpty.focus();
            }
        });
    }

    window.closeProfileOtpModal = function () {
            if (modal) {
                modal.classList.remove('show');
            }
            document.body.classList.remove('user-profile-modal-open');
        };
    });

    const phoneInput = document.getElementById('phone');

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '');

            if (!this.value.startsWith('09')) {
                this.value = '09' + this.value.replace(/^0*/, '');
            }

            this.value = this.value.slice(0, 11);
        });
    }
</script>

@endsection