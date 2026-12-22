@extends('admin.layout.master')

@section('title', 'Formulate New Fragrance')
@section('page_title', 'Vault Formulation Studio')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Create New Fragrance</h3>
            <p class="text-white-50 small mb-0">Define flacon packaging, stock levels, and concentration metrics.</p>
        </div>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Catalogue
        </a>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <!-- Left: Main Fragrance Details -->
            <div class="col-lg-8">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                    <h5 class="font-serif text-white mb-3">1. Essence Profile</h5>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Fragrance Title</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Santal Impérial Extrait" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Maison / Brand</label>
                            <select name="brand" class="form-select" required>
                                @if(isset($brands) && count($brands) > 0)
                                    @foreach($brands as $b)
                                        <option value="{{ $b->name }}">{{ $b->name }}</option>
                                    @endforeach
                                @else
                                    <option>AURA MAJESTÉ</option>
                                    <option>AURA PRIVÉE</option>
                                    <option>AURA ATELIER</option>
                                    <option>AURA NOCTURNE</option>
                                    <option>AURA RIVIERA</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Olfactory Category</label>
                            <select name="category" class="form-select" required>
                                @if(isset($categories) && count($categories) > 0)
                                    @foreach($categories as $c)
                                        <option value="{{ $c->name }}">{{ $c->name }}</option>
                                    @endforeach
                                @else
                                    <option>Extrait de Parfum</option>
                                    <option>Eau de Parfum</option>
                                    <option>Designer / Luxury Fashion House</option>
                                    <option>Heritage Niche Perfumery</option>
                                @endif
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Concentration Grade</label>
                        <select name="concentration" class="form-select">
                            <option>32% Pure Extrait de Parfum</option>
                            <option>30% Extrait de Parfum</option>
                            <option>25% Concentrated EDP</option>
                            <option>22% Eau de Parfum</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Poetic Description</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Detail the story of the botanicals, harvest conditions, and olfactory evolution..."></textarea>
                    </div>
                </div>
            </div>

            <!-- Right: Commercial Pricing, Inventory & Image Upload -->
            <div class="col-lg-4">
                <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                    <h5 class="font-serif text-white mb-3">Pricing & Flacon Image</h5>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Retail Price ($ USD)</label>
                        <input type="number" step="0.01" name="price" class="form-control" placeholder="245.00" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Original Compare Price ($ USD)</label>
                        <input type="number" step="0.01" name="original_price" class="form-control" placeholder="290.00">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Stock Quantity (Flacons in Paris)</label>
                        <input type="number" name="stock" class="form-control" placeholder="25" required>
                    </div>

                    <!-- Dynamic Product Images Section with "Add More" Button -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-white-50 small mb-0">
                                <i class="bi bi-images text-gold me-1"></i> Product Images
                            </label>
                            <button type="button" id="addMoreImageBtn" class="btn btn-outline-gold btn-sm py-1 px-2" style="font-size: 0.78rem;">
                                <i class="bi bi-plus-circle me-1"></i> Add More Image
                            </button>
                        </div>
                        <div class="form-text text-white-50 mb-3" style="font-size: 0.72rem;">
                            The 1st image is the primary cover. Click "Add More Image" to add extra angles, flacon details, or packaging.
                        </div>

                        <!-- Dynamic List of Image Inputs -->
                        <div id="imageInputsContainer" class="d-flex flex-column gap-3">
                            <!-- Image Row 1 (Primary Cover) -->
                            <div class="image-upload-row p-3 rounded bg-dark-surface border border-gold-subtle" data-row-id="1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-gold text-dark small fw-bold row-label">Image #1 (Primary Cover)</span>
                                </div>
                                <input type="file" name="product_images[]" class="form-control product-image-input" accept="image/*" required>
                                <div class="image-preview-wrapper mt-2 text-center" style="display: none;">
                                    <span class="text-white-50 small d-block mb-1">Preview:</span>
                                    <img src="" alt="Flacon Preview" class="img-fluid rounded border border-dark-subtle" style="max-height: 140px; object-fit: cover;">
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-3">
                        <i class="bi bi-check-circle-fill me-2"></i> Publish to Vault
                    </button>
                </div>
            </div>
        </div>
    </form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('imageInputsContainer');
    const addBtn = document.getElementById('addMoreImageBtn');

    function updateRowLabels() {
        const rows = container.querySelectorAll('.image-upload-row');
        rows.forEach((row, idx) => {
            const label = row.querySelector('.row-label');
            const fileInput = row.querySelector('.product-image-input');
            const removeBtn = row.querySelector('.remove-row-btn');

            if (idx === 0) {
                if (label) {
                    label.className = 'badge bg-gold text-dark small fw-bold row-label';
                    label.textContent = 'Image #1 (Primary Cover)';
                }
                if (fileInput) fileInput.required = true;
                if (removeBtn) removeBtn.style.display = 'none';
            } else {
                if (label) {
                    label.className = 'badge bg-dark-card border border-gold-subtle text-gold small fw-bold row-label';
                    label.textContent = `Image #${idx + 1}`;
                }
                if (fileInput) fileInput.required = false;
                if (removeBtn) removeBtn.style.display = 'inline-block';
            }
        });
    }

    function attachRowEvents(row) {
        const fileInput = row.querySelector('.product-image-input');
        const previewWrap = row.querySelector('.image-preview-wrapper');
        const previewImg = previewWrap ? previewWrap.querySelector('img') : null;
        const removeBtn = row.querySelector('.remove-row-btn');

        if (fileInput && previewWrap && previewImg) {
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        previewImg.src = event.target.result;
                        previewWrap.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                } else {
                    previewWrap.style.display = 'none';
                    previewImg.src = '';
                }
            });
        }

        if (removeBtn) {
            removeBtn.addEventListener('click', () => {
                row.remove();
                updateRowLabels();
            });
        }
    }

    // Attach to initial row
    container.querySelectorAll('.image-upload-row').forEach(attachRowEvents);

    // Add More button click handler
    if (addBtn && container) {
        addBtn.addEventListener('click', () => {
            const currentCount = container.querySelectorAll('.image-upload-row').length;
            const newIndex = currentCount + 1;

            const newRow = document.createElement('div');
            newRow.className = 'image-upload-row p-3 rounded bg-dark-surface border border-dark-subtle';
            newRow.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-dark-card border border-gold-subtle text-gold small fw-bold row-label">Image #${newIndex}</span>
                    <button type="button" class="btn btn-link text-danger p-0 text-decoration-none remove-row-btn" style="font-size: 0.8rem;">
                        <i class="bi bi-trash3 me-1"></i> Remove
                    </button>
                </div>
                <input type="file" name="product_images[]" class="form-control product-image-input" accept="image/*">
                <div class="image-preview-wrapper mt-2 text-center" style="display: none;">
                    <span class="text-white-50 small d-block mb-1">Preview:</span>
                    <img src="" alt="Flacon Preview" class="img-fluid rounded border border-dark-subtle" style="max-height: 140px; object-fit: cover;">
                </div>
            `;

            container.appendChild(newRow);
            attachRowEvents(newRow);
            updateRowLabels();
        });
    }
});
</script>
@endpush
