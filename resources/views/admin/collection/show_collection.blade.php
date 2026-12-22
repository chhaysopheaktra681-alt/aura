@extends('admin.layout.master')

@section('title', 'Collection Details: ' . $collection->name)
@section('page_title', 'Collection Details & Formulations')

@section('content')

    <!-- Top Action Bar -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Collection Details: {{ $collection->name }}</h3>
            <p class="text-white-50 small mb-0">View fragrances curated under this collection and assign created perfumes.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.collections.index') }}" class="btn btn-outline-gold btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Return to Collections
            </a>
            <a href="{{ route('admin.collections.edit', $collection->id) }}" class="btn btn-gold btn-sm">
                <i class="bi bi-pencil-square me-1"></i> Edit Collection
            </a>
        </div>
    </div>

    <!-- Collection Banner Card -->
    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4 shadow-sm">
        <div class="row align-items-center g-4">
            <div class="col-md-3 col-lg-2 text-center text-md-start">
                <img src="{{ $collection->image_url }}" alt="{{ $collection->name }}" class="img-fluid rounded border border-gold-subtle shadow" style="max-height: 140px; width: 100%; object-fit: cover;">
            </div>
            <div class="col-md-9 col-lg-10">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h4 class="font-serif text-white mb-0">{{ $collection->name }}</h4>
                    <span class="badge bg-gold text-dark fw-bold small">{{ $collection->products->count() }} Scents Formulated</span>
                    <span class="badge bg-success bg-opacity-25 text-success small">{{ ucfirst($collection->status ?? 'Published') }}</span>
                </div>
                <div class="text-white-50 font-monospace small mb-2">
                    <i class="bi bi-link-45deg text-gold"></i> slug: {{ $collection->slug }}
                </div>
                <p class="text-white-50 small mb-0" style="line-height: 1.6;">
                    {{ $collection->description ?: 'No artisanal description provided for this collection.' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Section 1: Add Product to This Collection -->
    <div class="p-4 rounded-3 bg-dark-card border border-gold-subtle mb-4 shadow-sm" id="addProductSection">
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-plus-circle-fill text-gold fs-5"></i>
            <h5 class="font-serif text-white mb-0">Add Created Product to This Collection</h5>
        </div>
        <p class="text-white-50 small mb-3">
            Select any fragrance created in the atelier catalog to assign it directly under <strong>{{ $collection->name }}</strong>.
        </p>

        @if($availableProducts->isNotEmpty())
            <form action="{{ route('admin.collections.products.add', $collection->id) }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label text-white-50 small">Select Created Fragrance Product</label>
                        <select name="product_id" class="form-select bg-dark border-dark-subtle text-white" required>
                            <option value="">-- Choose a Product from Catalog --</option>
                            @foreach($availableProducts as $prod)
                                <option value="{{ $prod->id }}">
                                    [{{ $prod->sku }}] {{ $prod->name }} — {{ $prod->brand->name ?? 'Maison' }} (${{ number_format($prod->price, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-gold w-100 py-2">
                            <i class="bi bi-plus-lg me-1"></i> Add Product to Collection
                        </button>
                    </div>
                </div>
            </form>
        @else
            <div class="p-3 rounded bg-dark border border-dark-subtle text-white-50 small">
                <i class="bi bi-info-circle text-gold me-2"></i>
                All active products in your catalog are already assigned to this collection, or no products have been created yet.
                <a href="{{ route('admin.products.create') }}" class="text-gold text-decoration-underline ms-1">Create a new product here</a>.
            </div>
        @endif
    </div>

    <!-- Section 2: Products Under This Collection -->
    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="font-serif text-white mb-1">Fragrances Under This Collection</h5>
                <p class="text-white-50 small mb-0">Listing of all flacons catalogued in {{ $collection->name }}.</p>
            </div>
            <span class="badge bg-dark-surface border border-gold-subtle text-gold px-3 py-2">
                {{ $collection->products->count() }} Flacons
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-dark-custom mb-0">
                <thead>
                    <tr>
                        <th>Visual</th>
                        <th>Fragrance & SKU</th>
                        <th>Maison / Brand</th>
                        <th>Concentration</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($collection->products as $product)
                        <tr>
                            <td>
                                <img src="{{ $product->image ?: 'https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=150&q=80' }}" alt="{{ $product->name }}" class="rounded border border-dark-subtle" style="width: 48px; height: 56px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="font-serif text-white fw-bold">{{ $product->name }}</div>
                                <span class="font-monospace text-white-50 small">{{ $product->sku }}</span>
                            </td>
                            <td>
                                <span class="text-gold small">{{ $product->brand->name ?? '—' }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $product->concentration ?? 'Extrait de Parfum' }}</span>
                            </td>
                            <td>
                                <span class="font-serif text-white fw-bold">${{ number_format($product->price, 2) }}</span>
                            </td>
                            <td>
                                <span class="text-white-50 small">{{ $product->stock }} in vault</span>
                            </td>
                            <td>
                                <span class="badge bg-success bg-opacity-25 text-success badge-status">{{ $product->status }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-gold p-1 px-2" title="Edit Product in Catalog">
                                        <i class="bi bi-pencil me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.collections.products.remove', [$collection->id, $product->id]) }}" method="POST" onsubmit="return confirm('Remove {{ addslashes($product->name) }} from this collection?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2" title="Remove from this Collection">
                                            <i class="bi bi-x-circle me-1"></i> Remove
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-white-50">
                                <i class="bi bi-box-seam fs-2 d-block mb-2 text-gold"></i>
                                No fragrances have been added to this collection yet.
                                <p class="small mt-1 text-white-50">Use the selector above to assign products to <strong>{{ $collection->name }}</strong>.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

