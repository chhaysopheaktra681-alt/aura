@extends('front.master')

@section('title', 'Privé Member Sign In | AURA Haute Parfumerie Paris')

@section('content')

    <section class="py-5" style="background: radial-gradient(circle at 50% 30%, rgba(197, 168, 128, 0.1) 0%, rgba(12, 13, 16, 0.98) 70%);">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-5">
                    <div class="p-5 rounded-4 bg-dark-surface border border-gold-subtle shadow-lg">
                        <div class="text-center mb-4">
                            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.72rem;">Atelier Privé</span>
                            <h2 class="font-serif text-white display-6 mb-2">Sign In</h2>
                            <p class="text-white-50 small">Access your private allocations, saved scents, and concierge orders.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-4">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="alert alert-success bg-success bg-opacity-25 border-success text-white small mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        @if (session('info'))
                            <div class="alert alert-info bg-dark-card border border-gold-subtle text-gold small mb-4 d-flex align-items-center gap-2">
                                <i class="bi bi-info-circle-fill fs-5"></i>
                                <span>{{ session('info') }}</span>
                            </div>
                        @endif

                        @if (session('error'))
                            <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-4 d-flex align-items-center gap-2">
                                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                <span>{{ session('error') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('login.post') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label text-white-50 small">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="name@domain.com" required>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label text-white-50 small mb-0">Password</label>
                                    <a href="#" class="text-gold small text-decoration-none" style="font-size: 0.75rem;">Forgot Password?</a>
                                </div>
                                <input type="password" name="password" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="••••••••" required>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" checked>
                                <label class="form-check-label text-white-50 small" for="rememberMe">
                                    Remember me on this secure terminal
                                </label>
                            </div>

                            <button type="submit" class="btn btn-luxe-gold w-100 py-3 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Login
                            </button>

                            <div class="text-center text-white-50 small">
                                Don't have an account?
                                <a href="{{ route('register') }}" class="text-gold text-decoration-none fw-semibold ms-1">Create Account</a>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection
