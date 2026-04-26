<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - PLV Website</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Additional UI Enhancements */
        .otp-input {
            letter-spacing: 6px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            border: 2px solid #ccc;
            border-radius: 10px;
            padding: 12px;
            width: 220px;
            outline: none;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }
        .otp-input:focus {
            border-color: #007bff;
            box-shadow: 0 0 6px rgba(0, 123, 255, 0.3);
        }

        .btn-primary, .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            padding: 12px 20px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #007bff;
            color: #fff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: #28a745;
            color: #fff;
        }
        .btn-secondary:hover {
            background-color: #1e7e34;
            transform: translateY(-2px);
        }

        .btn-secondary:disabled {
            background-color: #6c757d;
            cursor: not-allowed;
            transform: none;
        }

        .countdown-text {
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
            margin-top: 8px;
        }
        .alert-success, .alert-danger {
            transition: opacity 0.5s ease-in-out;
        }
    </style>
</head>
<body class="login-body">
    <div class="login-page-container">
        <!-- Left Branding Section -->
        <div class="login-brand-section">
            <img src="{{ asset('uploads/PamantasanNgLungsodNgValenzuelaLogo.png') }}" alt="PLV Logo" class="login-logo">
            <h1 class="login-brand-title">PLV Campus Navigation</h1>
            <p class="login-brand-subtitle">Pamantasan ng Lungsod ng Valenzuela</p>

            <div class="login-features">
                <div class="login-feature">
                    <i class="fas fa-calendar-check"></i>
                    <span>Campus Visitation</span>
                </div>
                <div class="login-feature">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>AR Navigation</span>
                </div>
                <div class="login-feature">
                    <i class="fas fa-bullhorn"></i>
                    <span>Announcements</span>
                </div>
            </div>
        </div>

        <!-- Right Verification Form -->
        <div class="login-form-section">
            <div class="log-container">
                <h2 class="title">Verify Your Email</h2>
                <p class="subtitle">Enter the 6-digit code sent to your email address</p>

                <div class="log-form-container">
                    <form action="{{ route('user.verify.otp') }}" method="POST">
                        @csrf
                        <div class="input-group" style="text-align:center;">
                            <label for="otp_code">Verification Code</label><br>
                            <input type="text" id="otp_code" name="otp_code" placeholder="- - - - - -" required maxlength="6" class="otp-input" inputmode="numeric" pattern="[0-9]*"oninput="this.value = this.value.replace(/[^0-9]/g, '')"/>
                            @error('otp_code')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary" style="margin-top: 20px;">
                            <i class="fas fa-check-circle"></i> Verify Account
                        </button>
                    </form>
                </div>

                <!-- Resend Code Section -->
                <div class="resend-section" style="margin-top: 20px;">
                    <form id="resendForm" action="{{ route('user.verify.resend') }}" method="POST">
                        @csrf
                        <input type="hidden" name="email" value="{{ session('email') }}">
                        <button
                            id="resendBtn"
                            type="submit"
                            class="btn-secondary"
                            {{ !empty($remainingSeconds) && $remainingSeconds > 0 ? 'disabled' : '' }}
                        >
                            <i class="fas fa-paper-plane"></i> Resend OTP
                        </button>
                    </form>
                    <div id="countdownText" class="countdown-text"></div>
                </div>

                <p class="account-prompt" style="margin-top:25px;">
                    Already verified? <a href="/login" class="signup-link">Log In</a>
                </p>

                <p class="footer">
                    <a href="/terms">Terms of Use</a> | <a href="/privacy">Privacy Policy</a>
                </p>
            </div>
        </div>
    </div>

   <script>
        document.addEventListener('DOMContentLoaded', function () {
            const otpInput = document.getElementById('otp_code');
            const resendForm = document.getElementById('resendForm');
            const resendBtn = document.getElementById('resendBtn');
            const countdownText = document.getElementById('countdownText');

            let remainingSeconds = {{ $remainingSeconds ?? 0 }};
            let countdownInterval = null;

            if (otpInput) {
                otpInput.addEventListener('input', function (e) {
                    e.target.value = e.target.value.replace(/\D/g, '');
                });
            }

            function updateCountdownUI() {
                if (remainingSeconds > 0) {
                    resendBtn.disabled = true;
                    resendBtn.innerHTML = '<i class="fas fa-clock"></i> Resend OTP';
                    countdownText.textContent = `You can resend a new code in ${remainingSeconds} second${remainingSeconds !== 1 ? 's' : ''}`;
                } else {
                    resendBtn.disabled = false;
                    resendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Resend OTP';
                    countdownText.textContent = '';
                }
            }

            function startCountdown() {
                updateCountdownUI();

                if (countdownInterval) {
                    clearInterval(countdownInterval);
                }

                if (remainingSeconds > 0) {
                    countdownInterval = setInterval(() => {
                        remainingSeconds--;
                        updateCountdownUI();

                        if (remainingSeconds <= 0) {
                            clearInterval(countdownInterval);
                        }
                    }, 1000);
                }
            }

            if (resendForm) {
                resendForm.addEventListener('submit', function () {
                    resendBtn.disabled = true;
                    resendBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                });
            }

            startCountdown();

            setTimeout(() => {
                document.querySelectorAll('.alert-success, .alert-danger').forEach(alert => {
                    alert.style.transition = 'opacity 0.5s ease';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                });
            }, 5000);
        });
    </script>
</body>
</html>
