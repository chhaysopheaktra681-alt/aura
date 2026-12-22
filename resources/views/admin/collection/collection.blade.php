@extends('admin.layout.master')

@section('title', 'Scent Collections')
@section('page_title', 'Curated Olfactory Collections')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Fragrance Collections</h3>
            <p class="text-white-50 small mb-0">Seasonal realms, permanent vaults, and limited extraits series.</p>
        </div>
        <div>
            <a href="{{ route('admin.collections.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Create Collection</span>
            </a>
        </div>
    </div>

    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Visual</th>
                        <th>Collection Title</th>
                        <th>Slug</th>
                        <th>Description</th>
                        <th>Formulations</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($collections as $col)
                        <tr>
                            <td>
                                <img src="{{ $col->image_url }}" alt="{{ $col->name }}" class="rounded border border-gold-subtle" style="width: 54px; height: 42px; object-fit: cover;">
                            </td>
                            <td>
                                <a href="{{ route('admin.collections.show', $col->id) }}" class="font-serif text-white fw-bold text-decoration-none hover-gold" title="View details of this collection">
                                    {{ $col->name }}
                                </a>
                            </td>
                            <td>
                                <span class="font-monospace text-white-50 small">{{ $col->slug }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small text-truncate d-inline-block" style="max-width: 280px;">
                                    {{ $col->description ?: 'No description provided' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.collections.show', $col->id) }}" class="badge bg-dark-surface border border-gold-subtle text-gold text-decoration-none" title="View products under this collection">
                                    <i class="bi bi-eye me-1"></i> {{ $col->products_count ?? 0 }} Scents
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-25 text-success badge-status">{{ $col->status ?? 'published' }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <!-- View Details of Products in Collection -->
                                    <a href="{{ route('admin.collections.show', $col->id) }}" class="btn btn-sm btn-link text-info p-1" title="View Products in Collection">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>

                                    <!-- Add Product to Collection -->
                                    <button type="button" class="btn btn-sm btn-link text-success p-1" data-bs-toggle="modal" data-bs-target="#addProductModal-{{ $col->id }}" title="Add Product to Collection">
                                        <i class="bi bi-plus-circle-fill"></i>
                                    </button>

                                    <!-- Edit Collection -->
                                    <a href="{{ route('admin.collections.edit', $col->id) }}" class="btn btn-sm btn-link text-gold p-1" title="Edit Collection">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Delete Collection -->
                                    <a href="{{ route('admin.collections.delete', $col->id) }}" class="btn btn-sm btn-link text-danger p-1" title="Delete Collection">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-white-50">
                                <i class="bi bi-collection fs-2 d-block mb-2 text-gold"></i>
                                No seasonal or haute collections created yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modals: Add Product to Collection Quick Popup -->
    @foreach ($collections as $col)
        <div class="modal fade" id="addProductModal-{{ $col->id }}" tabindex="-1" aria-labelledby="addProductModalLabel-{{ $col->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content bg-dark-card border border-gold-subtle text-white">
                    <form action="{{ route('admin.collections.products.add', $col->id) }}" method="POST">
                        @csrf
                        <div class="modal-header border-dark-subtle">
                            <h5 class="modal-title font-serif" id="addProductModalLabel-{{ $col->id }}">
                                <i class="bi bi-plus-circle-fill text-gold me-2"></i> Add Product to {{ $col->name }}
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label text-white-50 small">Select Created Fragrance Product</label>
                                @if(isset($availableProducts) && $availableProducts->isNotEmpty())
                                    <select name="product_id" class="form-select bg-dark border-dark-subtle text-white" required>
                                        <option value="">-- Choose a Product from Catalog --</option>
                                        @foreach ($availableProducts as $prod)
                                            <option value="{{ $prod->id }}" {{ $prod->collection_id == $col->id ? 'disabled' : '' }}>
                                                [{{ $prod->sku }}] {{ $prod->name }} — {{ $prod->brand->name ?? 'Maison' }} (${{ number_format($prod->price, 2) }})
                                                @if($prod->collection_id == $col->id) (Already in this collection) @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text text-white-50 small mt-2">
                                        Assigns this fragrance to <strong>{{ $col->name }}</strong> so it appears on the storefront and collection showcases.
                                    </div>
                                @else
                                    <div class="p-3 rounded bg-dark border border-dark-subtle text-white-50 small">
                                        No fragrances have been created in the catalog yet.
                                        <a href="{{ route('admin.products.create') }}" class="text-gold ms-1">Create a product first</a>.
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="modal-footer border-dark-subtle d-flex justify-content-between">
                            <a href="{{ route('admin.collections.show', $col->id) }}" class="btn btn-outline-info btn-sm">
                                <i class="bi bi-eye me-1"></i> View All Products in Collection
                            </a>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                                @if(isset($availableProducts) && $availableProducts->isNotEmpty())
                                    <button type="submit" class="btn btn-gold btn-sm">
                                        <i class="bi bi-check-circle me-1"></i> Add Product
                                    </button>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

@endsection
