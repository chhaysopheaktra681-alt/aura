@extends('admin.layout.master')

@section('title', 'Client Registry')
@section('page_title', 'Client & Privé Member Registry')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Privé Members & Customers</h3>
            <p class="text-white-50 small mb-0">Client tiers, lifetime spending, registered ateliers, and access roles.</p>
        </div>
        <div>
            <a href="{{ route('admin.users.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill"></i>
                <span>Register Client</span>
            </a>
        </div>
    </div>

    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Email Address</th>
                        <th>Privé Tier</th>
                        <th>Acquisitions</th>
                        <th>Total Spend</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-dark-surface border border-gold-subtle d-flex align-items-center justify-content-center text-gold" style="width: 36px; height: 36px;">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div>
                                        <div class="font-serif text-white fw-bold">{{ $user['name'] }}</div>
                                        <span class="text-white-50" style="font-size: 0.7rem;">Member since {{ $user['joined_at'] }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $user['email'] }}</span>
                            </td>
                            <td>
                                <span class="badge bg-dark-surface border border-gold-subtle text-gold small">
                                    <i class="bi bi-gem me-1"></i>{{ $user['tier'] }}
                                </span>
                            </td>
                            <td>
                                <span class="text-white small fw-semibold">{{ $user['orders_count'] }} orders</span>
                            </td>
                            <td>
                                <span class="font-serif text-white fw-bold">${{ number_format($user['total_spent'], 2) }}</span>
                            </td>
                            <td>
                                @if(!empty($user['is_super_admin']))
                                    <span class="badge bg-gold text-dark fw-bold small">
                                        <i class="bi bi-shield-lock-fill me-1"></i>Super Admin
                                    </span>
                                @else
                                    <span class="badge {{ $user['role'] === 'Administrator' || $user['role'] === 'Admin' ? 'bg-danger' : 'bg-secondary' }} bg-opacity-25 text-{{ $user['role'] === 'Administrator' || $user['role'] === 'Admin' ? 'danger' : 'light' }} small">
                                        {{ $user['role'] }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-25 text-success badge-status">{{ $user['status'] }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.users.edit', $user['id']) }}" class="btn btn-sm btn-link text-gold p-1" title="Edit Profile">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if(empty($user['is_super_admin']))
                                        <a href="{{ route('admin.users.delete', $user['id']) }}" class="btn btn-sm btn-link text-danger p-1" title="Deactivate">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    @else
                                        <span class="btn btn-sm btn-link text-white-50 p-1 disabled" title="Protected Super Admin (cannot be deleted)" style="cursor: not-allowed; opacity: 0.5;">
                                            <i class="bi bi-lock-fill text-gold"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-white-50">
                                <i class="bi bi-people fs-2 d-block mb-2 text-gold"></i>
                                No users or client accounts registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

