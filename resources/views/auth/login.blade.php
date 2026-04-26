<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PLV Website</title>
    
    <link rel="icon" href="{{ asset('uploads/PLVFav.png') }}" type="image/png">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="login-body">
    <div class="login-page-container">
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

        <div class="login-form-section">
            <div class="log-container">
                <h2 class="title">Welcome Back</h2>
                <p class="subtitle">Log in to continue to PLV Website</p>

                <div class="log-form-container">
                    <form action="{{ route('login') }}" method="POST" novalidate>
                        @csrf

                        <div class="input-group">
                            <label for="loginemail">Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input
                                    type="email"
                                    id="loginemail"
                                    name="loginemail"
                                    placeholder="Enter your email"
                                    required
                                    value="{{ old('loginemail') }}"
                                >
                            </div>
                            @error('loginemail')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="loginpassword">Password</label>
                            <div class="input-with-icon password-field">
                                <i class="fas fa-lock"></i>
                                <input
                                    type="password"
                                    id="loginpassword"
                                    name="loginpassword"
                                    placeholder="Enter your password"
                                    required
                                >
                                <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('loginpassword')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="remember-me">
                            <label class="checkbox-container">
                                <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <span class="checkmark"></span>
                                Remember me
                            </label>
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-sign-in-alt"></i> Log in
                        </button>
                    </form>
                </div>

                <p class="account-prompt">
                    Don't have an account? <a href="/register" class="signup-link">Sign Up</a>
                </p>

                <p class="footer">
                    <a href="/terms">Terms of Use</a> | <a href="/privacy">Privacy Policy</a>
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.querySelector('.toggle-password');
            const passwordInput = document.getElementById('loginpassword');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const icon = this.querySelector('i');
                    const isPassword = passwordInput.getAttribute('type') === 'password';

                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

                    if (icon) {
                        icon.classList.toggle('fa-eye', !isPassword);
                        icon.classList.toggle('fa-eye-slash', isPassword);
                    }
                });
            }
        });
    </script>

    

    @include('partials.global-swal')
</body>
</html>