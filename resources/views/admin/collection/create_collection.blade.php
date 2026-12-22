@extends('admin.layout.master')

@section('title', 'Create Collection')
@section('page_title', 'Curate New Collection')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">New Fragrance Collection</h3>
            <p class="text-white-50 small mb-0">Group perfumes into thematic realms (e.g. Extraits Noirs, Floral, Marine).</p>
        </div>
        <a href="{{ route('admin.collections.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Collections
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.collections.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Collection Title</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Les Extraits Noirs" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Collection Image (Browse from Local PC) -->
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">
                            <i class="bi bi-image text-gold me-1"></i> Collection Cover Image (Browse from Local PC)
                        </label>
                        <input type="file" name="image" id="collectionImageInput" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/jpg" onchange="previewImage(this)">
                        <div class="form-text text-white-50 small">Select a high-resolution banner image from your local computer (JPEG, PNG, WEBP - Max 5MB).</div>
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <!-- Live Image Preview Box -->
                        <div id="imagePreviewContainer" class="mt-3 p-2 rounded-3 border border-dark-subtle bg-dark text-center d-none" style="max-width: 280px;">
                            <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded" style="max-height: 160px; object-fit: cover;">
                            <span class="d-block text-gold small mt-1"><i class="bi bi-check-circle me-1"></i> Ready for upload</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Describe the creative inspiration, mood, and botanicals featured...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-gold py-2 px-4">
                        <i class="bi bi-check-circle-fill me-1"></i> Save Collection
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const preview = document.getElementById('imagePreview');
            const container = document.getElementById('imagePreviewContainer');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                container.classList.add('d-none');
            }
        }
    </script>

@endsection
