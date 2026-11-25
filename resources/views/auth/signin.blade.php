@extends('bawanytraders.layouts.app')

@section('title', 'Sign In | Bawany Traders Official')

@push('styles')
    <link rel="stylesheet" href="{{ asset('bawanytraders/assets/css/signin.css') }}">
@endpush

@section('content')
    <main>
        <!-- Sign-In Card Section -->
        <section class="signin-section" style="padding: 40px 0;">
            <div class="signin-card">
                <!-- Left Side - Visual Welcome Panel -->
                <div class="signin-visual-panel">
                    <img class="signin-hero-bg" src="{{ asset('bawanytraders/images/signin-hero.jpg') }}" alt="Welcome Back - Bawany Traders Official" onerror="this.src='{{ asset('bawanytraders/images/logo.png') }}'">
                    <div class="signin-visual-overlay"></div>
                    
                    <div class="signin-visual-content">
                        <div class="signin-flourish">
                            <i class="fas fa-shield-alt" style="font-size: 2rem; color: var(--primary-teal);"></i>
                        </div>
                        
                        <h2 class="welcome-heading">Welcome Back</h2>
                        <p class="welcome-subtext">Sign in to continue shopping for your favorite gadgets at Bawany Traders Official.</p>
                        
                        <!-- Benefits list -->
                        <div class="benefits-list">
                            <div class="benefit-item">
                                <div class="benefit-icon-container">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="benefit-content">
                                    <h4 class="benefit-title">100% Authentic Products</h4>
                                    <p class="benefit-desc">Guaranteed genuine electronics & accessories</p>
                                </div>
                            </div>

                            <div class="benefit-item">
                                <div class="benefit-icon-container">
                                    <i class="fas fa-truck"></i>
                                </div>
                                <div class="benefit-content">
                                    <h4 class="benefit-title">Advance Payment</h4>
                                    <p class="benefit-desc">Safe & protected payment methods</p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Right Side - Sign-In Form -->
                <div class="signin-form-panel">
                    <div class="signin-breadcrumb">
                        <a href="{{ route('home') }}">Home</a> &gt; <a href="#">Account</a> &gt; <span>Sign In</span>
                    </div>
                    
                    <h1 class="form-heading" style="font-family: var(--font-primary); font-weight: 700; color: var(--text-dark);">Sign In</h1>
                    <p class="form-subtext">Welcome back! Please enter your details to sign in.</p>
                    
                    <!-- Login Form -->
                    <form class="signin-form" method="POST" action="{{ url('/sign-in') }}">
                        @csrf

                        <!-- Status & Warning alerts -->
                        @if (session('status'))
                            <div style="color: #00969A; margin-bottom: 15px; font-size: 0.9rem; font-weight: 500;">
                                {{ session('status') }}
                            </div>
                        @endif
                        @if (session('warning'))
                            <div style="color: #D97706; margin-bottom: 15px; font-size: 0.9rem; font-weight: 500;">
                                {{ session('warning') }}
                            </div>
                        @endif
                        @if (session('error'))
                            <div style="color: #E11D48; margin-bottom: 15px; font-size: 0.9rem; font-weight: 500;">
                                {{ session('error') }}
                            </div>
                        @endif
                        
                        <!-- Email Input -->
                        <div class="input-group">
                            <label class="input-label" for="signinEmail">Email Address</label>
                            <div class="input-wrapper">
                                <i class="far fa-envelope input-icon-left"></i>
                                <input type="email" name="email" id="signinEmail" class="form-input" placeholder="Enter your email address" value="{{ old('email') }}" required autofocus>
                            </div>
                            @error('email')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Password Input -->
                        <div class="input-group">
                            <label class="input-label" for="signinPassword">Password</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon-left"></i>
                                <input type="password" name="password" id="signinPassword" class="form-input" placeholder="Enter your password" required>
                                <button type="button" class="password-toggle" id="togglePasswordBtn" aria-label="Toggle password visibility">
                                    <i class="far fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Options (Remember me & Forgot Password) -->
                        <div class="form-options">
                            <label class="remember-me-container">
                                <input type="checkbox" name="remember" value="1" id="rememberMe" class="remember-me-checkbox">
                                Remember me
                            </label>
                            <a href="{{ route('password.request') }}" class="forgot-password-link">Forgot Password?</a>
                        </div>
                        
                        <!-- Sign In Button -->
                        <button type="submit" class="btn-signin" style="background: var(--primary-teal); color: var(--white); border-radius: 8px; font-weight: 700;">Sign In</button>
                        
                        <!-- Social Login Divider -->
                        <div class="form-divider">or continue with</div>
                        
                        <!-- Social login buttons -->
                        <div class="social-container">
                            <a href="{{ route('google.redirect') }}" class="btn-social google-btn" style="text-decoration: none; width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--border-gray); padding: 10px; border-radius: 8px; color: var(--text-dark); font-weight: 600;">
                                <svg viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                                    <path fill="#EA4335" d="M12 5.04c1.66 0 3.2.57 4.38 1.69l3.27-3.27C17.67 1.53 14.98 0 12 0 7.35 0 3.37 2.67 1.43 6.56l3.86 3C6.26 6.84 8.91 5.04 12 5.04z"/>
                                    <path fill="#4285F4" d="M23.49 12.27c0-.81-.07-1.59-.2-2.36H12v4.51h6.46c-.29 1.48-1.14 2.73-2.4 3.58l3.76 2.92c2.2-2.03 3.67-5.01 3.67-8.65z"/>
                                    <path fill="#FBBC05" d="M5.29 14.44a7.136 7.136 0 0 1 0-4.88l-3.86-3a11.967 11.967 0 0 0 0 10.88l3.86-3z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.97-1.07 7.96-2.91l-3.76-2.92c-1.1.74-2.5 1.18-4.2 1.18-3.09 0-5.74-1.8-6.71-4.52l-3.86 3C3.37 21.33 7.35 24 12 24z"/>
                                </svg>
                                <span>Continue with Google</span>
                            </a>
                        </div>
                        
                        <!-- Bottom Links -->
                        <p class="signin-footer-text" style="margin-top: 20px; text-align: center;">Don’t have an account? <a href="{{ route('sign-up') }}" style="color: var(--primary-teal); font-weight: 600;">Create Account</a></p>
                        <p class="signin-terms-text" style="text-align: center; font-size: 0.8rem; color: var(--text-muted);">By signing in, you agree to our <a href="{{ route('bawany.terms') }}">Terms</a> &amp; <a href="{{ route('bawany.privacy') }}">Privacy Policy</a>.</p>
                    </form>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btn = document.getElementById('togglePasswordBtn');
            const pass = document.getElementById('signinPassword');
            const icon = document.getElementById('togglePasswordIcon');
            if (btn && pass && icon) {
                btn.addEventListener('click', function() {
                    if (pass.type === 'password') {
                        pass.type = 'text';
                        icon.className = 'far fa-eye-slash';
                    } else {
                        pass.type = 'password';
                        icon.className = 'far fa-eye';
                    }
                });
            }
        });
    </script>
@endpush
