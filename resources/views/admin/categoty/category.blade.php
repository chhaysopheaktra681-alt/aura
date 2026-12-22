@extends('admin.layout.master')

@section('title', 'Categories Management')
@section('page_title', 'Fragrance Categories')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Fragrance Categories</h3>
            <p class="text-white-50 small mb-0">Manage perfume classifications, olfactory families, and fragrance types.</p>
        </div>
        <div>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Add Category</span>
            </a>
        </div>
    </div>

    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Category Name</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Formulations</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $cat)
                        <tr>
                            <td>
                                <div class="font-serif text-white fw-bold">{{ $cat->name }}</div>
                            </td>
                            <td>
                                <span class="font-monospace text-white-50 small">{{ $cat->slug }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small text-truncate d-inline-block" style="max-width: 320px;">
                                    {{ $cat->description ?: 'No description provided' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-dark-surface border border-gold-subtle text-gold">{{ $cat->products_count ?? 0 }} Scents</span>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-25 text-success badge-status">{{ $cat->status ?? 'active' }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-link text-gold p-1" title="Edit Category">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    @if(($cat->products_count ?? 0) > 0)
                                        <span class="btn btn-sm btn-link text-white-50 p-1 disabled" title="Category has {{ $cat->products_count }} active product(s) and cannot be deleted" style="cursor: not-allowed; opacity: 0.4;">
                                            <i class="bi bi-trash3"></i>
                                        </span>
                                    @else
                                        <a href="{{ route('admin.categories.delete', $cat->id) }}" class="btn btn-sm btn-link text-danger p-1" title="Delete Category">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-white-50">
                                <i class="bi bi-tags fs-2 d-block mb-2 text-gold"></i>
                                No fragrance categories created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
