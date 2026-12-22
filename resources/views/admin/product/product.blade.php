@extends('admin.layout.master')

@section('title', 'Fragrance Vault')
@section('page_title', 'Fragrances & Formulations')

@section('content')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Fragrance Catalogue</h3>
            <p class="text-white-50 small mb-0">Active extraits, eau de parfums, and limited reserves.</p>
        </div>
        <div>
            <a href="{{ route('admin.products.create') }}" class="btn btn-gold d-inline-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i>
                <span>Formulate New Scent</span>
            </a>
        </div>
    </div>

    <!-- Products Card Table -->
    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 mb-3 border-bottom border-dark-subtle">
            <div class="d-flex align-items-center gap-2">
                <span class="text-white small fw-bold">Active Formulations:</span>
                <span class="badge bg-gold">{{ $products->total() }} Items</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <input type="text" class="form-control form-control-sm bg-dark-surface border-dark-subtle text-white" placeholder="Filter by note or name..." style="width: 220px;">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark-custom">
                <thead>
                    <tr>
                        <th>Flacon</th>
                        <th>Name & SKU</th>
                        <th>Maison Brand</th>
                        <th>Concentration</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="rounded border border-dark-subtle" style="width: 48px; height: 56px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="font-serif text-white fw-bold">{{ $product['name'] }}</div>
                                <span class="text-white-50 small font-monospace">{{ $product['sku'] }}</span>
                            </td>
                            <td>
                                <span class="text-gold small fw-semibold">{{ $product['brand'] }}</span>
                                <div class="text-white-50" style="font-size: 0.72rem;">{{ $product['collection'] }}</div>
                            </td>
                            <td>
                                <span class="badge bg-dark-surface border border-gold-subtle text-gold small">{{ $product['concentration'] }}</span>
                            </td>
                            <td>
                                <span class="font-serif text-white fw-bold">${{ number_format($product['price'], 2) }}</span>
                                @if (!empty($product['original_price']))
                                    <div class="text-white-50 small text-decoration-line-through">${{ number_format($product['original_price'], 2) }}</div>
                                @endif
                            </td>
                            <td>
                                <span class="text-white small fw-semibold">{{ $product['stock'] }} units</span>
                            </td>
                            <td>
                                <span class="badge {{ $product['status'] === 'Active' ? 'bg-success' : 'bg-warning text-dark' }} bg-opacity-25 text-{{ $product['status'] === 'Active' ? 'success' : 'warning' }} badge-status">
                                    {{ $product['status'] }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('product.detail', $product['id']) }}" target="_blank" class="btn btn-sm btn-link text-white-50 p-1" title="View in Boutique">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product['id']) }}" class="btn btn-sm btn-link text-gold p-1" title="Edit Formulation">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="{{ route('admin.products.delete', $product['id']) }}" class="btn btn-sm btn-link text-danger p-1" title="Archive / Delete">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-white-50">
                                <i class="bi bi-droplet-half fs-2 d-block mb-2 text-gold"></i>
                                No fragrances formulated yet. Click "Formulate New Scent" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top border-dark-subtle">
                <div class="text-white-50 small">
                    Showing <span class="text-gold fw-semibold">{{ $products->firstItem() }}</span> to <span class="text-gold fw-semibold">{{ $products->lastItem() }}</span> of <span class="text-gold fw-semibold">{{ $products->total() }}</span> formulations
                </div>
                <div>
                    {{ $products->links() }}
                </div>
            </div>
        @endif
    </div>

@endsection

