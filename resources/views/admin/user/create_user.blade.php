@extends('admin.layout.master')

@section('title', 'Register Client')
@section('page_title', 'Create Client Profile')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">New Client Account</h3>
            <p class="text-white-50 small mb-0">Enroll a connoisseur into the Privé Salon registry.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Registry
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Baroness Camille de L'Isle" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="camille@domain.fr" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Privé Membership Tier</label>
                            <select name="tier" class="form-select">
                                <option>Privé Silver</option>
                                <option>Privé Gold</option>
                                <option>Privé Black Diamond</option>
                                <option>Atelier VIP</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">System Role</label>
                            <select name="role" class="form-select">
                                <option>Customer</option>
                                <option>VIP Customer</option>
                                <option>Staff / Nose Assistant</option>
                                <option>Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Initial Temporary Password</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Status</label>
                            <select name="status" class="form-select">
                                <option>Active</option>
                                <option>Pending Verification</option>
                            </select>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold py-2 px-4">
                        <i class="bi bi-person-check-fill me-1"></i> Enroll Client
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection

