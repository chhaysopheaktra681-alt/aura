@extends('admin.layout.master')

@section('title', 'Edit Category: ' . $category->name)
@section('page_title', 'Update Category')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">Edit Category: {{ $category->name }}</h3>
            <p class="text-white-50 small mb-0">Modify category name and description.</p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Categories
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Category Name</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5">{{ old('description', $category->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-gold py-2 px-4">
                            <i class="bi bi-check-circle-fill me-1"></i> Update Category
                        </button>
                        <a href="{{ route('admin.categories.delete', $category->id) }}" class="btn btn-outline-danger py-2 px-4">
                            Delete
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
