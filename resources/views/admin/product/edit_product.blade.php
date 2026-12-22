@extends('admin.layout.master')

@section('title', 'Edit ' . $product['name'])
@section('page_title', 'Refine Fragrance Formulation')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Edit Formulation: {{ $product['name'] }}</h3>
            <p class="text-white-50 small mb-0">Modify stock counts, pricing, and flacon imagery.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Catalogue
        </a>
    </div>

    <form action="{{ route('admin.products.update', $product['id']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row g-4">
            <!-- Left: Main Fragrance Details -->
            <div class="col-lg-8">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                    <h5 class="font-serif text-white mb-3">1. Essence Details</h5>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Fragrance Title</label>
                        <input type="text" name="name" class="form-control" value="{{ $product['name'] }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Maison / Brand</label>
                            <select name="brand" class="form-select" required>
                                @php
                                    $currentBrand = $product->brand?->name ?? (is_string($product->brand ?? null) ? $product->brand : ($product['brand'] ?? ''));
                                @endphp
                                @if(isset($brands) && count($brands) > 0)
                                    @foreach($brands as $b)
                                        <option value="{{ $b->name }}" {{ strcasecmp($currentBrand, $b->name) === 0 ? 'selected' : '' }}>{{ $b->name }}</option>
                                    @endforeach
                                    @if(!empty($currentBrand) && !$brands->contains('name', $currentBrand))
                                        <option value="{{ $currentBrand }}" selected>{{ $currentBrand }}</option>
                                    @endif
                                @else
                                    <option {{ $currentBrand === 'AURA MAJESTÉ' ? 'selected' : '' }}>AURA MAJESTÉ</option>
                                    <option {{ $currentBrand === 'AURA PRIVÉE' ? 'selected' : '' }}>AURA PRIVÉE</option>
                                    <option {{ $currentBrand === 'AURA ATELIER' ? 'selected' : '' }}>AURA ATELIER</option>
                                    <option {{ $currentBrand === 'AURA NOCTURNE' ? 'selected' : '' }}>AURA NOCTURNE</option>
                                    <option {{ $currentBrand === 'AURA RIVIERA' ? 'selected' : '' }}>AURA RIVIERA</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Olfactory Category</label>
                            <select name="category" class="form-select" required>
                                @php
                                    $currentCat = $product->category?->name ?? (is_string($product->category ?? null) ? $product->category : ($product['category'] ?? ''));
                                @endphp
                                @if(isset($categories) && count($categories) > 0)
                                    @foreach($categories as $c)
                                        <option value="{{ $c->name }}" {{ strcasecmp($currentCat, $c->name) === 0 ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                    @if(!empty($currentCat) && !$categories->contains('name', $currentCat))
                                        <option value="{{ $currentCat }}" selected>{{ $currentCat }}</option>
                                    @endif
                                @else
                                    <option {{ $currentCat === 'Extrait de Parfum' ? 'selected' : '' }}>Extrait de Parfum</option>
                                    <option {{ $currentCat === 'Eau de Parfum' ? 'selected' : '' }}>Eau de Parfum</option>
                                    <option {{ $currentCat === 'Designer / Luxury Fashion House' ? 'selected' : '' }}>Designer / Luxury Fashion House</option>
                                    <option {{ $currentCat === 'Heritage Niche Perfumery' ? 'selected' : '' }}>Heritage Niche Perfumery</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Concentration Grade</label>
                        <select name="concentration" class="form-select">
                            <option {{ str_contains($product['concentration'] ?? '', '32%') ? 'selected' : '' }}>32% Pure Extrait de Parfum</option>
                            <option {{ str_contains($product['concentration'] ?? '', '30%') ? 'selected' : '' }}>30% Extrait de Parfum</option>
                            <option {{ str_contains($product['concentration'] ?? '', '25%') ? 'selected' : '' }}>25% Concentrated EDP</option>
                            <option {{ str_contains($product['concentration'] ?? '', '22%') || str_contains($product['concentration'] ?? '', '20%') ? 'selected' : '' }}>22% Eau de Parfum</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Poetic Description</label>
                        <textarea name="description" class="form-control" rows="5">{{ $product['description'] ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Commercial Pricing & Inventory -->
            <div class="col-lg-4">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                    <h5 class="font-serif text-white mb-3">Pricing & Flacon Image</h5>

                    <!-- Flacon Preview Box -->
                    <div class="mb-3 text-center p-2 rounded bg-dark-surface border border-gold-subtle">
                        <span class="text-white-50 small d-block mb-1">Current Flacon Preview:</span>
                        <img id="editFlaconPreview" src="{{ $product['image'] }}" alt="Flacon Preview" class="img-fluid rounded" style="max-height: 140px; object-fit: cover;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">
                            <i class="bi bi-image text-gold me-1"></i> Replace Primary Image
                        </label>
                        <input type="file" name="image_file" id="editImageInput" class="form-control" accept="image/*">
                        <div class="form-text text-white-50" style="font-size: 0.72rem;">Browse file to replace current flacon cover.</div>
                    </div>

                    <!-- Current & Additional Gallery Images -->
                    @if (!empty($product['gallery']) && is_array($product['gallery']) && count($product['gallery']) > 0)
                        <div class="mb-3 p-2 rounded bg-dark-surface border border-dark-subtle">
                            <span class="text-gold small fw-semibold d-block mb-2">Existing Gallery Photos ({{ count($product['gallery']) }}):</span>
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($product['gallery'] as $gIdx => $gUrl)
                                    <img src="{{ $gUrl }}" alt="Gallery {{ $gIdx + 1 }}" class="rounded border border-dark-subtle" style="width: 52px; height: 60px; object-fit: cover;">
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Dynamic Additional Images with Add More Button -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-white-50 small mb-0">
                                <i class="bi bi-images text-gold me-1"></i> Add More Product Images
                            </label>
                            <button type="button" id="addMoreEditImageBtn" class="btn btn-outline-gold btn-sm py-1 px-2" style="font-size: 0.78rem;">
                                <i class="bi bi-plus-circle me-1"></i> Add More Image
                            </button>
                        </div>
                        <div id="editImageInputsContainer" class="d-flex flex-column gap-2">
                            <!-- Dynamic image rows appear here when clicking Add More -->
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Retail Price ($ USD)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="{{ $product['price'] }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Original Compare Price ($ USD)</label>
                        <input type="number" step="0.01" name="original_price" class="form-control" value="{{ $product['original_price'] ?? '' }}">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Stock Quantity (Paris)</label>
                        <input type="number" name="stock" class="form-control" value="{{ $product['stock'] }}" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-gold py-3">
                            <i class="bi bi-save2-fill me-2"></i> Update Formulation
                        </button>
                        <a href="{{ route('admin.products.delete', $product['id']) }}" class="btn btn-outline-danger">
                            <i class="bi bi-trash3 me-1"></i> Delete This Scent
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const editFileInput = document.getElementById('editImageInput');
    const previewImg = document.getElementById('editFlaconPreview');

    if (editFileInput && previewImg) {
        editFileInput.addEventListener('change', (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    previewImg.src = event.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }

    const addEditBtn = document.getElementById('addMoreEditImageBtn');
    const editContainer = document.getElementById('editImageInputsContainer');

    if (addEditBtn && editContainer) {
        addEditBtn.addEventListener('click', () => {
            const count = editContainer.querySelectorAll('.edit-image-row').length + 1;
            const row = document.createElement('div');
            row.className = 'edit-image-row p-2 rounded bg-dark-surface border border-dark-subtle';
            row.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark-card border border-gold-subtle text-gold small">New Image #${count}</span>
                    <button type="button" class="btn btn-link text-danger p-0 text-decoration-none remove-edit-row-btn" style="font-size: 0.75rem;">
                        <i class="bi bi-trash3 me-1"></i> Remove
                    </button>
                </div>
                <input type="file" name="product_images[]" class="form-control form-control-sm" accept="image/*">
                <div class="preview-wrap mt-2 text-center" style="display: none;">
                    <img src="" alt="Preview" class="img-fluid rounded border border-dark-subtle" style="max-height: 100px; object-fit: cover;">
                </div>
            `;
            editContainer.appendChild(row);

            const fileInp = row.querySelector('input[type="file"]');
            const previewWrap = row.querySelector('.preview-wrap');
            const previewImgEl = row.querySelector('img');
            const rmBtn = row.querySelector('.remove-edit-row-btn');

            fileInp.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        previewImgEl.src = event.target.result;
                        previewWrap.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewWrap.style.display = 'none';
                    previewImgEl.src = '';
                }
            });

            rmBtn.addEventListener('click', () => {
                row.remove();
            });
        });
    }
});
</script>
@endpush
