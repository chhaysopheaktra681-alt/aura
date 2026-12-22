@extends('admin.layout.master')

@section('title', 'Edit Collection: ' . $collection->name)
@section('page_title', 'Update Collection')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Edit Collection: {{ $collection->name }}</h3>
            <p class="text-white-50 small mb-0">Update collection visual assets, title, and description.</p>
        </div>
        <a href="{{ route('admin.collections.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Collections
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.collections.update', $collection->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Collection Title</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $collection->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Collection Image (Browse from Local PC) -->
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">
                            <i class="bi bi-image text-gold me-1"></i> Collection Cover Image (Browse from Local PC)
                        </label>

                        <!-- Existing Image Preview if available -->
                        @if($collection->image)
                            <div class="mb-2 d-flex align-items-center gap-3 p-2 rounded-3 bg-dark border border-dark-subtle" style="max-width: 380px;">
                                <img src="{{ $collection->image_url }}" alt="{{ $collection->name }}" class="rounded" style="width: 70px; height: 50px; object-fit: cover;">
                                <div class="small">
                                    <span class="text-white d-block">Current Cover Image</span>
                                    <span class="text-white-50 font-monospace" style="font-size: 0.72rem;">{{ basename($collection->image) }}</span>
                                </div>
                            </div>
                        @endif

                        <input type="file" name="image" id="collectionImageInput" class="form-control @error('image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp,image/jpg" onchange="previewEditImage(this)">
                        <div class="form-text text-white-50 small">Select a new image from your computer to replace the current banner (JPEG, PNG, WEBP - Max 5MB).</div>
                        @error('image')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror

                        <!-- Live Preview Box for newly selected file -->
                        <div id="imageEditPreviewContainer" class="mt-3 p-2 rounded-3 border border-dark-subtle bg-dark text-center d-none" style="max-width: 280px;">
                            <img id="imageEditPreview" src="#" alt="New Preview" class="img-fluid rounded" style="max-height: 160px; object-fit: cover;">
                            <span class="d-block text-gold small mt-1"><i class="bi bi-arrow-up-circle me-1"></i> New image selected</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description', $collection->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold py-2 px-4">
                            <i class="bi bi-check-circle-fill me-1"></i> Update Collection
                        </button>
                        <a href="{{ route('admin.collections.delete', $collection->id) }}" class="btn btn-outline-danger py-2 px-4">
                            Delete
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewEditImage(input) {
            const preview = document.getElementById('imageEditPreview');
            const container = document.getElementById('imageEditPreviewContainer');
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
