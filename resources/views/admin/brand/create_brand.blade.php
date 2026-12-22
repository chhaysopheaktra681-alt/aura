@extends('admin.layout.master')

@section('title', 'Register Maison')
@section('page_title', 'Register New Perfume House')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-serif text-white mb-1">New Maison / Brand</h3>
            <p class="text-white-50 small mb-0">Record perfume house identity and brand story.</p>
        </div>
        <a href="{{ route('admin.brands.index') }}" class="btn btn-outline-gold btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Return to Maisons
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="p-4 p-md-5 rounded-3 bg-dark-card border border-dark-subtle">
                <form action="{{ route('admin.brands.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Brand / Maison Title</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Maison Francis Kurkdjian" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="Detail the core botanicals, extraction principles, and heritage story...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-gold py-2 px-4">
                        <i class="bi bi-check-circle-fill me-1"></i> Register Brand
                    </button>
                </form>
            </div>
        </div>
    </div>

@endsection
