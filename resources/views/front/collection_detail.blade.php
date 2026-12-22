@extends('front.master')

@section('title', $collection->name . ' | Collection | AURA Haute Parfumerie Paris')
@section('meta_description', Str::limit($collection->description ?? 'Explore exclusive fragrances curated under the ' . $collection->name . ' collection at AURA Haute Parfumerie.', 160))

@section('content')

    <!-- Breadcrumb -->
    <div class="border-bottom border-dark-subtle py-3 bg-dark">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('collections') }}" class="text-white-50 text-decoration-none">Collections</a></li>
                    <li class="breadcrumb-item active text-gold fw-semibold" aria-current="page">{{ $collection->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Collection Showcase Hero -->
    <section class="py-5 border-bottom border-dark-subtle position-relative overflow-hidden" style="background: radial-gradient(circle at 50% 20%, rgba(197, 168, 128, 0.15) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container py-4">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-md-5 col-lg-4 text-center">
                    <div class="position-relative d-inline-block w-100">
                        <img src="{{ $collection->image_url }}" alt="{{ $collection->name }}" class="img-fluid rounded-4 border border-gold-subtle shadow-lg" style="width: 100%; max-height: 320px; object-fit: cover;">
                        <span class="position-absolute top-0 start-0 m-3 badge bg-dark bg-opacity-75 text-gold border border-gold-subtle px-3 py-2">
                            <i class="bi bi-stars me-1"></i> Haute Collection
                        </span>
                    </div>
                </div>

                <div class="col-md-7 col-lg-8">
                    <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">Curated Realm</span>
                    <h1 class="font-serif text-white display-4 fw-bold mb-3">{{ $collection->name }}</h1>
                    <p class="text-white-50 lead mb-4" style="line-height: 1.8; font-size: 1.1rem;">
                        {{ $collection->description ?: 'An artisanal series of extraordinary fragrances composed by master perfumers, capturing rare botanical absolutes and noble resins.' }}
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="badge bg-gold text-dark fw-bold px-3 py-2 fs-6">
                            <i class="bi bi-droplet-half me-1"></i> {{ $totalCount }} Exclusive {{ Str::plural('Fragrance', $totalCount) }}
                        </span>
                        <a href="{{ route('collections') }}" class="btn btn-outline-gold btn-sm">
                            <i class="bi bi-grid-fill me-1"></i> All Collections
                        </a>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary btn-sm text-white-50">
                            <i class="bi bi-arrow-left me-1"></i> Full Catalogue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fragrances Under This Collection -->
    <section class="py-5" style="background-color: #0c0d10; min-height: 480px;">
        <div class="container py-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-end mb-4 pb-3 border-bottom border-dark-subtle gap-2">
                <div>
                    <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.15em; font-size: 0.75rem;">Formulations in Realm</span>
                    <h2 class="font-serif text-white h3 mb-0">{{ $collection->name }} Catalogue</h2>
                </div>
                <span class="text-white-50 small">
                    Showing <strong class="text-white">{{ $totalCount }}</strong> {{ Str::plural('fragrance', $totalCount) }} under this collection
                </span>
            </div>

            @if (count($perfumes) > 0)
                <div class="row g-4">
                    @foreach ($perfumes as $perfume)
                        <div class="col-sm-6 col-md-4 col-lg-3">
                            <div class="perfume-card">
                                <!-- Image Wrap & Badges -->
                                <div class="perfume-card-img-wrap">
                                    <span class="card-badge {{ $perfume['badge_class'] ?? 'badge-gold' }}">{{ $perfume['badge'] ?? 'Artisanal' }}</span>
                                    <button type="button" class="wishlist-btn" data-id="{{ $perfume['id'] }}" data-name="{{ $perfume['name'] }}" title="Save to wishlist">
                                        <i class="bi bi-heart"></i>
                                    </button>
                                    <img src="{{ $perfume['image'] }}" alt="{{ $perfume['name'] }}" loading="lazy">
                                    
                                    <!-- Quick Actions Overlay -->
                                    <div class="card-quick-actions">
                                        <button type="button" class="btn btn-sm btn-luxe-gold flex-grow-1 add-to-cart-btn"
                                            data-id="{{ $perfume['id'] }}"
                                            data-name="{{ $perfume['name'] }}"
                                            data-price="{{ $perfume['price'] }}"
                                            data-image="{{ $perfume['image'] }}"
                                            data-size="{{ $perfume['size'] }}">
                                            <i class="bi bi-bag-plus"></i> Add
                                        </button>
                                        <button type="button" class="btn btn-sm btn-luxe-dark quick-view-btn"
                                            data-id="{{ $perfume['id'] }}"
                                            data-name="{{ $perfume['name'] }}"
                                            data-brand="{{ $perfume['brand'] }}"
                                            data-price="{{ $perfume['price'] }}"
                                            data-image="{{ $perfume['image'] }}"
                                            data-desc="{{ $perfume['description'] }}"
                                            data-notes="{{ $perfume['top_notes'] }} • {{ $perfume['heart_notes'] }}">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="perfume-card-body">
                                    <span class="perfume-brand">{{ $perfume['brand'] }}</span>
                                    <a href="{{ route('product.detail', $perfume['id']) }}" class="perfume-name">
                                        {{ $perfume['name'] }}
                                    </a>
                                    <p class="perfume-subtitle">{{ $perfume['subtitle'] }}</p>

                                    <div class="perfume-notes-preview">
                                        <i class="bi bi-droplet-half text-gold"></i>
                                        <span class="text-truncate">{{ $perfume['family'] }}</span>
                                    </div>

                                    <div class="perfume-price-wrap">
                                        <div>
                                            <span class="perfume-price">${{ number_format($perfume['price'], 2) }}</span>
                                            @if ($perfume['original_price'])
                                                <span class="perfume-old-price">${{ number_format($perfume['original_price'], 2) }}</span>
                                            @endif
                                        </div>
                                        <div class="text-warning small">
                                            <i class="bi bi-star-fill"></i>
                                            <span class="text-white-50 ms-1">{{ $perfume['rating'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5 bg-dark-card rounded-4 border border-dark-subtle p-5 my-4">
                    <i class="bi bi-stars fs-1 text-gold d-block mb-3"></i>
                    <h4 class="font-serif text-white mb-2">No Fragrances In This Collection Yet</h4>
                    <p class="text-white-50 mb-4 mx-auto" style="max-width: 500px;">
                        Fragrances for <strong>{{ $collection->name }}</strong> are currently being compounded in our atelier. Please explore our full catalog in the meantime.
                    </p>
                    <a href="{{ route('products.index') }}" class="btn btn-gold py-2 px-4">
                        Browse All Fragrances
                    </a>
                </div>
            @endif
        </div>
    </section>

@endsection

