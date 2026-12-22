@extends('admin.layout.master')

@section('title', 'Maisons & Brands')
@section('page_title', 'Perfume Maisons & Houses')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Maison Portfolio</h3>
            <p class="text-white-50 small mb-0">Houses of fragrance compounding and atelier brands.</p>
        </div>
        <div>
            <a href="{{ route('admin.brands.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Register Maison</span>
            </a>
        </div>
    </div>

    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Maison Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Catalogue Formulas</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($brands as $brand)
                        <tr>
                            <td>
                                <div class="font-serif text-white fw-bold">{{ $brand->name }}</div>
                            </td>
                            <td>
                                <span class="font-monospace text-white-50 small">{{ $brand->slug }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small text-truncate d-inline-block" style="max-width: 320px;">
                                    {{ $brand->description ?: 'No description provided' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark-surface border border-gold-subtle text-gold">{{ $brand->products_count ?? 0 }} Scents</span>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-25 text-success badge-status">{{ $brand->status ?? 'active' }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn btn-sm btn-link text-gold p-1" title="Edit Maison">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('admin.brands.delete', $brand->id) }}" class="btn btn-sm btn-link text-danger p-1" title="Delete Maison">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-white-50">
                                <i class="bi bi-buildings fs-2 d-block mb-2 text-gold"></i>
                                No perfume maisons or houses registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
