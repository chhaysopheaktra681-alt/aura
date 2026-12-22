@extends('admin.layout.master')

@section('title', 'Delete Category: ' . $category->name)
@section('page_title', 'Delete Category')

@section('content')

    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5">
            <div class="p-5 rounded-4 bg-dark-card border border-danger shadow-lg text-center">
                <div class="d-inline-flex p-3 rounded-circle bg-danger bg-opacity-10 text-danger fs-1 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <h3 class="font-serif text-white mb-2">Delete Category?</h3>
                <p class="text-white-50 small mb-4">
                    Category: <strong>"{{ $category->name }}"</strong>
                </p>

                @if(($category->products_count ?? 0) > 0)
                    <div class="alert alert-danger bg-danger bg-opacity-10 border-danger text-danger text-start small mb-4">
                        <i class="bi bi-shield-exclamation me-2"></i>
                        This category cannot be deleted because it is currently assigned to <strong>{{ $category->products_count }} active fragrance formulation(s)</strong>. Please reassign or delete these products first.
                    </div>
                    <div class="d-flex justify-content-center">
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary w-75 py-2">
                            Return to Categories
                        </a>
                    </div>
                @else
                    <p class="text-white-50 small mb-4">
                        This category contains 0 products and can safely be deleted.
                    </p>
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex gap-3">
                            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary w-50 py-2">
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-danger w-50 py-2">
                                Confirm Delete
                            </button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

@endsection
