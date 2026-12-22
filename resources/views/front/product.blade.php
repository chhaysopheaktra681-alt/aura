@extends('front.master')

@section('title', 'All Fragrances & Collections | AURA Haute Parfumerie')
@section('meta_description', 'Explore our comprehensive library of extraits de parfum, artisanal eau de parfums, and niche accords.')

@section('content')

    <!-- Catalog Page Header -->
    <section class="py-5 border-bottom border-dark-subtle position-relative overflow-hidden" style="background: radial-gradient(circle at 50% 0%, rgba(197, 168, 128, 0.15) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container text-center py-4">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">The Haute Archive</span>
            <h1 class="font-serif text-white display-5 fw-bold mb-3">All Fragrance Formulations</h1>
            <p class="text-white-50 mx-auto mb-0" style="max-width: 620px; line-height: 1.7;">
                Formulated without compromise using the highest concentration of cold-pressed botanicals, rare resinoids, and pure essential oils.
            </p>
        </div>
    </section>

    <!-- Main Catalog Content -->
    <div class="container py-5">
        <div class="row g-4">
            <!-- Left Filter Sidebar -->
            <div class="col-lg-3">
                <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle sticky-top" style="top: 100px;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="font-serif text-white mb-0"><i class="bi bi-funnel text-gold me-2"></i> Refine Scent</h5>
                        <a href="{{ route('products.index') }}" class="text-gold small text-decoration-none">Reset All</a>
                    </div>

                    <!-- Search Input -->
                    <form action="{{ route('products.index') }}" method="GET" class="mb-4">
                        <div class="input-group">
                            <input type="text" name="q" value="{{ $searchQuery ?? '' }}" class="form-control form-control-sm bg-dark-card border-dark-subtle text-white" placeholder="Search notes...">
                            <button class="btn btn-sm btn-luxe-gold" type="submit"><i class="bi bi-search"></i></button>
                        </div>
                    </form>

                    <!-- Category Filter -->
                    @php
                        $filterCategories = $categories ?? \App\Models\Category::active()->withCount(['products' => fn($q) => $q->active()])->orderBy('name')->get();
                    @endphp
                    <div class="mb-4">
                        <h6 class="text-gold text-uppercase small fw-bold mb-3" style="letter-spacing: 0.1em;">Category</h6>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('products.index', array_merge(request()->except(['category', 'page']), [])) }}" class="text-decoration-none small d-flex justify-content-between align-items-center {{ empty($currentCategory) ? 'text-gold fw-bold' : 'text-white-50' }}">
                                <span>All Categories</span>
                            </a>
                            @foreach($filterCategories as $cat)
                                @php
                                    $isSelected = ($currentCategory == $cat->slug || (string)$currentCategory === (string)$cat->id || $currentCategory == $cat->name);
                                @endphp
                                <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="text-decoration-none small d-flex justify-content-between align-items-center {{ $isSelected ? 'text-gold fw-bold' : 'text-white-50' }}">
                                    <span>{{ $cat->name }}</span>
                                    @if(isset($cat->products_count))
                                        <span class="badge rounded-pill bg-dark border border-secondary text-white-50" style="font-size: 0.7rem;">{{ $cat->products_count }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>

                    @php
                        $activeCollections = \App\Models\Collection::published()->get();
                    @endphp
                    @if($activeCollections->isNotEmpty())
                        <!-- Curated Collections Filter -->
                        <div class="mb-4">
                            <h6 class="text-gold text-uppercase small fw-bold mb-3" style="letter-spacing: 0.1em;">Curated Collections</h6>
                            <div class="d-flex flex-column gap-2">
                                <a href="{{ route('products.index', array_merge(request()->query(), ['collection' => null])) }}" class="text-decoration-none small {{ empty($currentCollection) ? 'text-gold fw-bold' : 'text-white-50' }}">
                                    All Collections
                                </a>
                                @foreach($activeCollections as $aCol)
                                    <a href="{{ route('products.index', array_merge(request()->query(), ['collection' => $aCol->slug])) }}" class="text-decoration-none small d-flex justify-content-between {{ ($currentCollection ?? '') === $aCol->slug ? 'text-gold fw-bold' : 'text-white-50' }}">
                                        <span>{{ $aCol->name }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Atelier Guarantee Card -->
                    <div class="p-3 rounded bg-dark-card border border-dark-subtle mt-4">
                        <div class="d-flex align-items-center gap-2 text-gold mb-1 small fw-semibold">
                            <i class="bi bi-box2"></i> Sample First Policy
                        </div>
                        <p class="text-white-50 mb-0" style="font-size: 0.72rem; line-height: 1.5;">
                            Every full-sized decanter includes a matching 2ml test vial. Test on your skin before opening the sealed box.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Product Grid -->
            <div class="col-lg-9">
                <!-- Sorting & Counter Bar -->
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center pb-4 mb-4 border-bottom border-dark-subtle gap-3">
                    <span class="text-white-50 small">
                        Displaying <strong class="text-white">{{ count($perfumes) }}</strong> exceptional compositions
                        @if ($searchQuery) for search <em>"{{ $searchQuery }}"</em> @endif
                        @if ($currentCollection)
                            <span class="badge bg-gold text-dark ms-2">
                                <i class="bi bi-stars me-1"></i> Collection: {{ $currentCollection }}
                                <a href="{{ route('products.index', array_merge(request()->query(), ['collection' => null])) }}" class="text-dark ms-1 text-decoration-none fw-bold">&times;</a>
                            </span>
                        @endif
                        @if ($currentCategory)
                            <span class="badge bg-gold text-dark ms-2">
                                <i class="bi bi-tag me-1"></i> Category: {{ $currentCategory }}
                                <a href="{{ route('products.index', array_merge(request()->query(), ['category' => null])) }}" class="text-dark ms-1 text-decoration-none fw-bold">&times;</a>
                            </span>
                        @endif
                    </span>

                    <div class="d-flex align-items-center gap-2">
                        <label class="text-white-50 small text-nowrap mb-0">Sort By:</label>
                        <select class="form-select form-select-sm bg-dark-surface text-white border-dark-subtle" style="width: 170px;" onchange="location = this.value;">
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'featured'])) }}" {{ ($currentSort ?? '') === 'featured' ? 'selected' : '' }}>Featured</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_asc'])) }}" {{ ($currentSort ?? '') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'price_desc'])) }}" {{ ($currentSort ?? '') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="{{ route('products.index', array_merge(request()->query(), ['sort' => 'rating'])) }}" {{ ($currentSort ?? '') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                @if (count($perfumes) > 0)
                    <div class="row g-4">
                        @foreach ($perfumes as $perfume)
                            <div class="col-sm-6 col-md-4">
                                <div class="perfume-card">
                                    <!-- Image Wrap & Badges -->
                                    <div class="perfume-card-img-wrap">
                                        <span class="card-badge {{ $perfume['badge_class'] ?? 'badge-gold' }}">{{ $perfume['badge'] }}</span>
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
                    <div class="text-center py-5 bg-dark-surface rounded-3 border border-dark-subtle p-5">
                        <i class="bi bi-wind fs-1 text-gold d-block mb-3"></i>
                        <h4 class="font-serif text-white mb-2">No Fragrances Matched Your Filter</h4>
                        <p class="text-white-50 mb-4">Try clearing your filters or search criteria to view our entire collection.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-luxe-gold">Reset Filters</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

