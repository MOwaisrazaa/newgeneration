@extends('bawanytraders.layouts.app')

@section('title', 'Sign Up | Bawany Traders Official')

@push('styles')
    <link rel="stylesheet" href="{{ asset('bawanytraders/assets/css/signup.css') }}">
@endpush

@section('content')
    @php
        if (empty($countriesJson)) {
            $jsonPath = public_path('assets/js/countrycode.json');
            if (!file_exists($jsonPath)) {
                $jsonPath = resource_path('views/auth/countrycode.json');
            }
            try {
                $countriesJson = file_exists($jsonPath) ? (json_decode(file_get_contents($jsonPath), true) ?: []) : [];
            } catch (\Throwable $e) {
                $countriesJson = [];
            }
        }
    @endphp

    <main>
        <!-- Signup Card Section -->
        <section class="signup-section" style="padding: 40px 0;">
            <div class="signup-card">
                
                <!-- Left Visual Panel -->
                <div class="signup-visual-panel">
                    <img class="signup-hero-bg" src="{{ asset('bawanytraders/images/signup-hero.jpg') }}" alt="Join Bawany Traders Official" onerror="this.src='{{ asset('bawanytraders/images/logo.png') }}'">
                    <div class="signup-visual-overlay"></div>
                    
                    <div class="signup-visual-content">
                        <div class="signup-welcome-header">
                            <span class="eyebrow-text">Join Bawany Traders Official</span>
                            <hr class="eyebrow-line">
                            <h2 class="signup-visual-heading">Create Your<br>Account</h2>
                            <p class="signup-visual-desc">Sign up and enjoy a premium shopping experience with exclusive benefits.</p>
                            <hr class="decorative-line-short">
                        </div>

                        <!-- Account benefits list -->
                        <div class="signup-benefits-list">
                            <div class="signup-benefit-item">
                                <div class="signup-benefit-icon">
                                    <i class="fas fa-tag"></i>
                                </div>
                                <div class="signup-benefit-info">
                                    <h4 class="signup-benefit-title">Exclusive Offers</h4>
                                    <p class="signup-benefit-desc">Special member-only discounts and launch deals.</p>
                                </div>
                            </div>

                            <div class="signup-benefit-item">
                                <div class="signup-benefit-icon">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div class="signup-benefit-info">
                                    <h4 class="signup-benefit-title">Faster Checkout</h4>
                                    <p class="signup-benefit-desc">Save shipping address for 1-click ordering.</p>
                                </div>
                            </div>

                            <div class="signup-benefit-item">
                                <div class="signup-benefit-icon">
                                    <i class="far fa-heart"></i>
                                </div>
                                <div class="signup-benefit-info">
                                    <h4 class="signup-benefit-title">Wishlist & Save</h4>
                                    <p class="signup-benefit-desc">Save favorite gadgets and check availability.</p>
                                </div>
                            </div>

                            <div class="signup-benefit-item">
                                <div class="signup-benefit-icon">
                                    <i class="fas fa-shipping-fast"></i>
                                </div>
                                <div class="signup-benefit-info">
                                    <h4 class="signup-benefit-title">Real-Time Tracking</h4>
                                    <p class="signup-benefit-desc">Track order status from warehouse to doorstep.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Form Panel -->
                <div class="signup-form-panel">
                    <div class="signup-breadcrumb">
                        <a href="{{ route('home') }}">Home</a> &gt; <a href="{{ route('sign-in') }}">Account</a> &gt; <span style="color: var(--primary-teal); font-weight: 600;">Sign Up</span>
                    </div>

                    <h1 class="form-heading">Sign Up</h1>
                    <hr class="heading-underline" style="background-color: var(--primary-teal); width: 50px; height: 2.5px; border-radius: 2px; border: none; margin-bottom: 12px;">
                    <p class="form-subtext">Already have an account? <a href="{{ route('sign-in') }}" style="color: var(--primary-teal); font-weight: 600;">Sign in</a></p>

                    <!-- Registration Form -->
                    <form class="signup-form" id="signupForm" method="POST" action="{{ url('/sign-up') }}">
                        @csrf

                        @if (session('message'))
                            <div style="color: #D97706; margin-bottom: 15px; font-size: 0.9rem; font-weight: 500; grid-column: span 2;">
                                {{ session('message') }}
                            </div>
                        @endif

                        <!-- Full Name -->
                        <div class="input-group grid-col-full">
                            <label class="input-label" for="name">Full Name<span class="required-asterisk">*</span></label>
                            <div class="input-wrapper">
                                <i class="far fa-user input-icon-left"></i>
                                <input type="text" name="name" id="name" class="form-input" placeholder="Enter your full name" value="{{ old('name') }}" required>
                            </div>
                            @error('name')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email Address -->
                        <div class="input-group grid-col-full">
                            <label class="input-label" for="emailAddress">Email Address<span class="required-asterisk">*</span></label>
                            <div class="input-wrapper">
                                <i class="far fa-envelope input-icon-left"></i>
                                <input type="email" name="email" id="emailAddress" class="form-input" placeholder="Enter your email address" value="{{ old('email') }}" required>
                            </div>
                            @error('email')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Country Selection -->
                        <div class="input-group grid-col-half">
                            <label class="input-label" for="country">Country<span class="required-asterisk">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-globe input-icon-left" style="z-index: 10;"></i>
                                <select name="country" id="country" class="form-input" style="padding-left: 48px;" required>
                                    <option value="" disabled {{ old('country') ? '' : '' }}>Select Country</option>
                                    @foreach($countriesJson as $countryItem)
                                        <option value="{{ $countryItem['code'] }}" {{ old('country', 'PK') == $countryItem['code'] ? 'selected' : '' }}>
                                            {{ $countryItem['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('country')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Phone Number -->
                        <div class="input-group grid-col-half">
                            <label class="input-label" for="phone">Phone Number<span class="required-asterisk">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-phone-alt input-icon-left"></i>
                                <input type="text" name="phone" id="phone" class="form-input" placeholder="03XX-XXXXXXX" value="{{ old('phone') }}" required>
                            </div>
                            @error('phone')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="input-group grid-col-half">
                            <label class="input-label" for="password">Password<span class="required-asterisk">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon-left"></i>
                                <input type="password" name="password" id="password" class="form-input" placeholder="Create a password" required style="padding-right: 45px;">
                                <button type="button" class="password-toggle" id="togglePasswordBtn" aria-label="Show password">
                                    <i class="far fa-eye" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="input-group grid-col-half">
                            <label class="input-label" for="confirmPassword">Confirm Password<span class="required-asterisk">*</span></label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock input-icon-left"></i>
                                <input type="password" name="password_confirmation" id="confirmPassword" class="form-input" placeholder="Confirm your password" required style="padding-right: 45px;">
                                <button type="button" class="password-toggle" id="toggleConfirmPasswordBtn" aria-label="Show confirm password">
                                    <i class="far fa-eye" id="toggleConfirmPasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Terms & Conditions Checkbox -->
                        <div class="input-group grid-col-full">
                            <label class="terms-container">
                                <input type="checkbox" name="terms" value="1" id="termsAgreement" class="terms-checkbox" {{ old('terms') ? 'checked' : '' }} required>
                                <span>I agree to the <a href="{{ route('bawany.terms') }}" style="color: var(--primary-teal);">Terms & Conditions</a> and <a href="{{ route('bawany.privacy') }}" style="color: var(--primary-teal);">Privacy Policy</a></span>
                            </label>
                            @error('terms')
                                <div class="error-msg" style="display: block; color: #E11D48; font-size: 0.8rem; margin-top: 5px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="grid-col-full" style="margin-top: 10px;">
                            <button type="submit" id="signupSubmitBtn" class="btn-signup-submit" style="background: var(--primary-teal); color: var(--white); border-radius: 8px; font-weight: 700; width: 100%; padding: 12px;">
                                <i class="fas fa-user-plus" style="margin-right: 8px;"></i>
                                <span>Create Account</span>
                            </button>
                        </div>

                        <!-- Social Sign-up Divider -->
                        <div class="grid-col-full social-divider" style="margin: 20px 0 15px; text-align: center;">
                            or sign up with
                        </div>

                        <!-- Social Sign-up Buttons -->
                        <div class="grid-col-full social-signup-container">
                            <a href="{{ route('google.redirect') }}" class="btn-social-signup" style="text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 8px; border: 1px solid var(--border-gray); padding: 10px; border-radius: 8px; color: var(--text-dark); font-weight: 600;">
                                <svg viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                                    <path fill="#EA4335" d="M12 5.04c1.66 0 3.2.57 4.38 1.69l3.27-3.27C17.67 1.53 14.98 0 12 0 7.35 0 3.37 2.67 1.43 6.56l3.86 3C6.26 6.84 8.91 5.04 12 5.04z"/>
                                    <path fill="#4285F4" d="M23.49 12.27c0-.81-.07-1.59-.2-2.36H12v4.51h6.46c-.29 1.48-1.14 2.73-2.4 3.58l3.76 2.92c2.2-2.03 3.67-5.01 3.67-8.65z"/>
                                    <path fill="#FBBC05" d="M5.29 14.44a7.136 7.136 0 0 1 0-4.88l-3.86-3a11.967 11.967 0 0 0 0 10.88l3.86-3z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.97-1.07 7.96-2.91l-3.76-2.92c-1.1.74-2.5 1.18-4.2 1.18-3.09 0-5.74-1.8-6.71-4.52l-3.86 3C3.37 21.33 7.35 24 12 24z"/>
                                </svg>
                                <span>Continue with Google</span>
                            </a>
                        </div>

                        <!-- Security Shield Note -->
                        <div class="grid-col-full signup-security-note" style="margin-top: 15px; text-align: center; font-size: 0.8rem; color: var(--text-muted);">
                            <i class="fas fa-shield-alt" style="color: var(--primary-teal); margin-right: 4px;"></i>
                            <span>Your information is safe with us. We never share your details.</span>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </main>
@endsection

@push('scripts')
    <script src="{{ asset('bawanytraders/assets/js/signup.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function setupPasswordToggle(btnId, inputId, iconId, labelText) {
                const btn = document.getElementById(btnId);
                const pass = document.getElementById(inputId);
                const icon = document.getElementById(iconId);
                if (btn && pass && icon) {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        if (pass.type === 'password') {
                            pass.type = 'text';
                            icon.className = 'far fa-eye-slash';
                            btn.setAttribute('aria-label', 'Hide ' + labelText);
                        } else {
                            pass.type = 'password';
                            icon.className = 'far fa-eye';
                            btn.setAttribute('aria-label', 'Show ' + labelText);
                        }
                    });
                }
            }
            setupPasswordToggle('togglePasswordBtn', 'password', 'togglePasswordIcon', 'password');
            setupPasswordToggle('toggleConfirmPasswordBtn', 'confirmPassword', 'toggleConfirmPasswordIcon', 'confirm password');
        });
    </script>
@endpush
