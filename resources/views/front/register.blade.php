@extends('front.master')

@section('title', 'Create an account | AURA Haute Parfumerie Paris')

@section('content')

    <section class="py-5" style="background: radial-gradient(circle at 50% 30%, rgba(197, 168, 128, 0.1) 0%, rgba(12, 13, 16, 0.98) 70%);">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-6">
                    <div class="p-5 rounded-4 bg-dark-surface border border-gold-subtle shadow-lg">
                        <div class="text-center mb-4">
                            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.72rem;">AURA Paris</span>
                            <h2 class="font-serif text-white display-6 mb-2">Create an account</h2>
                            <p class="text-white-50 small">Create your account to manage orders, save your wishlist, and enjoy a personalized fragrance experience.</p>
                        </div>

                        @if (isset($errors) && $errors->any())
                            <div class="alert alert-danger bg-danger bg-opacity-25 border-danger text-white small mb-4">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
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

                        <form action="{{ route('register.post') }}" method="POST">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label text-white-50 small">First Name</label>
                                    <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="e.g. Jean" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-white-50 small">Last Name</label>
                                    <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="e.g. Dupont" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label text-white-50 small">Email Address</label>
                                    <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="name@domain.com" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-white-50 small">Phone Number (Optional)</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="+33 6 12 34 56 78">
                                </div>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-sm-6">
                                    <label class="form-label text-white-50 small">Password</label>
                                    <input type="password" name="password" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="••••••••" required>
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label text-white-50 small">Confirm Password</label>
                                    <input type="password" name="password_confirmation" class="form-control bg-dark-card border-dark-subtle text-white py-2" placeholder="••••••••" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-luxe-gold w-100 py-3 mb-3">
                                Register
                            </button>

                            <div class="text-center text-white-50 small">
                                Already have an account?
                                <a href="{{ route('login') }}" class="text-gold text-decoration-none fw-semibold ms-1">Sign In</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
