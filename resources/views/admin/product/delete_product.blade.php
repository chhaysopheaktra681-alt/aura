@extends('admin.layout.master')

@section('title', 'Delete ' . $product['name'])
@section('page_title', 'Archive Fragrance')

@section('content')

    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5">
            <div class="p-5 rounded-4 bg-dark-card border border-danger shadow-lg text-center">
                <div class="d-inline-flex p-3 rounded-circle bg-danger bg-opacity-10 text-danger fs-1 mb-3">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>

                <h3 class="font-serif text-white mb-2">Archive Fragrance?</h3>
                <p class="text-white-50 small mb-4">
                    Are you sure you wish to permanently decommission <strong>"{{ $product['name'] }}"</strong> ({{ $product['sku'] }}) from the active catalogue? This action cannot be reversed.
                </p>

                <div class="p-3 mb-4 rounded bg-dark-surface border border-dark-subtle d-flex align-items-center gap-3 text-start">
                    <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}" class="rounded border border-dark-subtle" style="width: 50px; height: 60px; object-fit: cover;">
                    <div>
                        <h6 class="font-serif text-white mb-0">{{ $product['name'] }}</h6>
                        <span class="text-gold small">{{ $product['brand'] }} &bull; ${{ number_format($product['price'], 2) }}</span>
                    </div>
                </div>

                <form action="{{ route('admin.products.destroy', $product['id']) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex gap-3">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary w-50 py-2">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-danger w-50 py-2">
                            Confirm Decommission
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

