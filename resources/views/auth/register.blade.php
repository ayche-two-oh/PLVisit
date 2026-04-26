<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - PLV Website</title>
    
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
                <h2 class="title">Create an Account</h2>
                <p class="subtitle">Sign up to access PLV Website features</p>

                <div class="log-form-container">
                    <form action="{{ route('register') }}" method="POST" novalidate>
                        @csrf

                        <div class="input-group">
                            <label for="first_name">First Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="first_name" name="first_name" placeholder="Enter your first name" required value="{{ old('first_name') }}">
                            </div>
                            @error('first_name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="last_name">Last Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" id="last_name" name="last_name" placeholder="Enter your last name" required value="{{ old('last_name') }}">
                            </div>
                            @error('last_name')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="email">Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="Enter your email address" required value="{{ old('email') }}">
                            </div>
                            @error('email')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="phone_number">Phone Number</label>
                            <div class="input-with-icon">
                                <i class="fas fa-phone"></i>
                                <input type="text" id="phone_number" name="phone_number" placeholder="09XXXXXXXXX" maxlength="11" required value="{{ old('phone_number') }}">
                            </div>
                            @error('phone_number')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <div class="input-with-icon password-field">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password" placeholder="Create a password" required>
                                <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                    </form>
                </div>

                <p class="account-prompt">
                    Already have an account? <a href="/login" class="signup-link">Log In</a>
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
        const passwordInput = document.getElementById('password');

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

        const phoneInput = document.getElementById('phone_number');
        if (phoneInput) {
            phoneInput.addEventListener('input', function () {
                this.value = this.value.replace(/\D/g, '').slice(0, 11);
            });
        }

        const firstNameInput = document.getElementById('first_name');
        if (firstNameInput) {
            firstNameInput.addEventListener('input', function () {
                this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            });
        }

        const lastNameInput = document.getElementById('last_name');
        if (lastNameInput) {
            lastNameInput.addEventListener('input', function () {
                this.value = this.value.replace(/[^A-Za-z\s]/g, '');
            });
        }
    });
</script>

    @include('partials.global-swal')
</body>
</html>