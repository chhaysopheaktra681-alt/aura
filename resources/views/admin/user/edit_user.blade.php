@extends('admin.layout.master')

@section('title', 'Edit Client: ' . $user['name'])
@section('page_title', 'Update Client Profile')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Edit Client: {{ $user['name'] }}</h3>
            <p class="text-white-50 small mb-0">Modify VIP tier, privileges, and profile settings.</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Registry
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.users.update', $user['id']) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ $user['name'] }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Email Address</label>
                            <input type="email" name="email" class="form-control" value="{{ $user['email'] }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Privé Membership Tier</label>
                            <select name="tier" class="form-select">
                                <option {{ $user['tier'] === 'Privé Silver' ? 'selected' : '' }}>Privé Silver</option>
                                <option {{ $user['tier'] === 'Privé Gold' ? 'selected' : '' }}>Privé Gold</option>
                                <option {{ $user['tier'] === 'Privé Black Diamond' ? 'selected' : '' }}>Privé Black Diamond</option>
                                <option {{ $user['tier'] === 'Atelier Director' ? 'selected' : '' }}>Atelier Director</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">System Role</label>
                            <select name="role" class="form-select">
                                <option {{ $user['role'] === 'Customer' ? 'selected' : '' }}>Customer</option>
                                <option {{ $user['role'] === 'VIP Customer' ? 'selected' : '' }}>VIP Customer</option>
                                <option {{ $user['role'] === 'Administrator' ? 'selected' : '' }}>Administrator</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Status</label>
                        <select name="status" class="form-select">
                            <option {{ $user['status'] === 'Active' ? 'selected' : '' }}>Active</option>
                            <option {{ $user['status'] === 'Suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold py-2 px-4">
                            <i class="bi bi-check-circle-fill me-1"></i> Update Profile
                        </button>
                        <a href="{{ route('admin.users.delete', $user['id']) }}" class="btn btn-outline-danger py-2 px-4">
                            Deactivate
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

