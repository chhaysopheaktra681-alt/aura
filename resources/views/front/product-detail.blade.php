@extends('front.master')

@section('title', ($product['name'] ?? 'Fragrance Detail') . ' | AURA Haute Parfumerie Paris')
@section('meta_description', $product['description'] ?? 'Artisanal Luxury Fragrance')

@section('content')

@if (!empty($product))
    <!-- Breadcrumb -->
    <div class="py-3 border-bottom border-dark-subtle" style="background-color: #0c0d10;">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 small" style="letter-spacing: 0.05em;">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-gold text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-white-50 text-decoration-none">Collections</a></li>
                    <li class="breadcrumb-item text-white active" aria-current="page">{{ $product['name'] }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Product Detail Section -->
    <section class="py-5">
        <div class="container py-3">
            <div class="row g-5">
                <!-- Left: Image Gallery Showcase -->
                <div class="col-lg-6">
                    <div class="sticky-top" style="top: 100px;">
                        @php
                            $allGalleryImages = !empty($product['all_images']) 
                                ? $product['all_images'] 
                                : array_values(array_unique(array_filter(array_merge([$product['image']], $product['gallery'] ?? []))));
                        @endphp
                        <div class="product-gallery-main mb-3">
                            <img src="{{ $allGalleryImages[0] ?? $product['image'] }}" alt="{{ $product['name'] }}" id="mainProductImg" class="img-fluid w-100 rounded">
                        </div>
                        @if (count($allGalleryImages) > 1)
                            <div class="d-flex gap-2 flex-wrap">
                                @foreach ($allGalleryImages as $idx => $galleryImg)
                                    <img src="{{ $galleryImg }}" alt="{{ $product['name'] }} Angle {{ $idx + 1 }}" class="product-thumb {{ $idx === 0 ? 'active' : '' }}">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right: Perfume Information & Purchase Options -->
                <div class="col-lg-6">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.8rem;">
                            {{ $product['brand'] }}
                        </span>
                        <span class="badge {{ $product['badge_class'] ?? 'badge-gold' }}">
                            {{ $product['concentration'] ?? 'Pure Extrait' }}
                        </span>
                    </div>

                    <h1 class="font-serif text-white display-5 fw-bold mb-2">{{ $product['name'] }}</h1>
                    <p class="text-gold fs-5 mb-3">{{ $product['subtitle'] }}</p>

                    <!-- Reviews & Rating -->
                    <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom border-dark-subtle">
                        <div class="text-warning">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <span class="text-white fw-bold ms-1">{{ $product['rating'] }}</span>
                        </div>
                        <span class="text-white-50 small">({{ $product['reviews_count'] }} verified client reviews)</span>
                        <span class="text-white-50">|</span>
                        <span class="text-success small"><i class="bi bi-check2-circle me-1"></i> In Stock in Paris</span>
                    </div>

                    <!-- Price -->
                    <div class="d-flex align-items-baseline gap-3 mb-4">
                        <span class="display-6 font-serif text-white fw-bold">${{ number_format($product['price'], 2) }}</span>
                        @if ($product['original_price'])
                            <span class="fs-5 text-muted text-decoration-line-through">${{ number_format($product['original_price'], 2) }}</span>
                            <span class="badge bg-danger small">Save ${{ number_format($product['original_price'] - $product['price'], 0) }}</span>
                        @endif
                    </div>

                    <!-- Description -->
                    <p class="text-white-50 mb-4" style="line-height: 1.8;">
                        {{ $product['description'] }}
                    </p>

                    <!-- Bottle Size Selection -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="text-white small fw-bold text-uppercase" style="letter-spacing: 0.1em;">Flacon Volume</label>
                            <span class="text-gold small"><i class="bi bi-droplet-half me-1"></i> Includes Atomizer</span>
                        </div>
                        <div class="d-flex gap-2">
                            @foreach ($product['sizes'] as $index => $size)
                                <div class="size-pill {{ $index === 0 ? 'active' : '' }}" data-size="{{ $size }}">
                                    {{ $size }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Quantity & Add to Cart -->
                    <div class="row g-3 mb-4">
                        <div class="col-auto">
                            <div class="qty-control h-100 p-1 bg-dark-card border-dark-subtle">
                                <button type="button" class="qty-btn" id="detailQtyMinus">-</button>
                                <input type="text" id="productQtyInput" class="qty-input" value="1" readonly>
                                <button type="button" class="qty-btn" id="detailQtyPlus">+</button>
                            </div>
                        </div>
                        <div class="col">
                            <button type="button" class="btn btn-luxe-gold w-100 py-3 main-add-cart-btn add-to-cart-btn"
                                data-id="{{ $product['id'] }}"
                                data-name="{{ $product['name'] }}"
                                data-price="{{ $product['price'] }}"
                                data-image="{{ $product['image'] }}"
                                data-size="{{ $product['size'] }}">
                                <i class="bi bi-bag-plus-fill me-2"></i> Add to Fragrance Bag
                            </button>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-luxe-dark p-3 wishlist-btn" data-id="{{ $product['id'] }}" data-name="{{ $product['name'] }}" title="Wishlist">
                                <i class="bi bi-heart fs-5"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Performance Metres (Longevity & Sillage) -->
                    <div class="p-4 rounded-3 bg-dark-card border border-dark-subtle mb-4">
                        <h6 class="text-gold text-uppercase small fw-bold mb-3" style="letter-spacing: 0.1em;">Olfactory Performance Metrics</h6>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between text-white-50 small mb-1">
                                <span>Longevity on Skin</span>
                                <strong class="text-white">24+ Hours (Extrait Grade)</strong>
                            </div>
                            <div class="progress" style="height: 6px; background-color: rgba(255,255,255,0.08);">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 95%;"></div>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex justify-content-between text-white-50 small mb-1">
                                <span>Sillage & Projection</span>
                                <strong class="text-white">Radiant & Intoxicating</strong>
                            </div>
                            <div class="progress" style="height: 6px; background-color: rgba(255,255,255,0.08);">
                                <div class="progress-bar bg-warning" role="progressbar" style="width: 88%;"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Olfactory Accord Pyramid -->
                    <div class="p-4 rounded-3 bg-dark-surface border border-gold-subtle mb-4">
                        <h6 class="text-gold text-uppercase small fw-bold mb-3" style="letter-spacing: 0.1em;">The Architecture of Notes</h6>
                        <div class="mb-2">
                            <strong class="text-white small d-block"><i class="bi bi-sparkles text-gold me-1"></i> Head (Top) Notes:</strong>
                            <span class="text-white-50 small">{{ $product['top_notes'] }}</span>
                        </div>
                        <div class="mb-2">
                            <strong class="text-white small d-block"><i class="bi bi-flower1 text-gold me-1"></i> Heart (Core) Notes:</strong>
                            <span class="text-white-50 small">{{ $product['heart_notes'] }}</span>
                        </div>
                        <div>
                            <strong class="text-white small d-block"><i class="bi bi-tree text-gold me-1"></i> Base (Dry Down) Notes:</strong>
                            <span class="text-white-50 small">{{ $product['base_notes'] }}</span>
                        </div>
                    </div>

                    <!-- Atelier Accordion Details -->
                    <div class="accordion accordion-flush" id="perfumeAccordion">
                        <div class="accordion-item bg-transparent border-dark-subtle">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white px-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    <i class="bi bi-droplet text-gold me-2"></i> Extraction & Ingredients
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse" data-bs-parent="#perfumeAccordion">
                                <div class="accordion-body px-0 text-white-50 small">
                                    Handcrafted in Grasse using non-denatured organic French grain alcohol. Formulated free of synthetic colorants, phthalates, and parabens. 100% vegan and cruelty-free.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item bg-transparent border-dark-subtle">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed bg-transparent text-white px-0" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    <i class="bi bi-gift text-gold me-2"></i> Complimentary Packaging & Samples
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#perfumeAccordion">
                                <div class="accordion-body px-0 text-white-50 small">
                                    Arrives encased in our signature velvet-lined noir gift box with embossed wax seal. Includes two 2ml travel vials of related extraits for your discovery.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Section -->
            <div class="mt-5 pt-5 border-top border-dark-subtle">
                <div class="row g-5">
                    <!-- Left: Reviews List -->
                    <div class="col-lg-7">
                        <div class="d-flex align-items-center justify-content-between mb-4">
                            <div>
                                <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.15em; font-size: 0.75rem;">Client Impressions</span>
                                <h3 class="font-serif text-white display-6 mb-0">Verified Reviews ({{ is_array($product) ? ($product['reviews_count'] ?? 0) : ($product->reviews ? $product->reviews->count() : 0) }})</h3>
                            </div>
                            <div class="text-warning fs-5">
                                <i class="bi bi-star-fill text-gold"></i>
                                <span class="text-white font-serif fs-5 fw-bold ms-1">{{ number_format((float)(is_array($product) ? ($product['rating'] ?? 5.0) : ($product->rating ?? 5.0)), 1) }}</span>
                                <span class="text-white-50 small">/ 5.0</span>
                            </div>
                        </div>

                        @php
                            $reviewsList = is_array($product) ? ($product['reviews'] ?? []) : ($product->reviews ?? []);
                        @endphp
                        @if (!empty($reviewsList) && count($reviewsList) > 0)
                            @foreach ($reviewsList as $rev)
                                @php
                                    $revName = is_array($rev) ? ($rev['customer_name'] ?? 'Connoisseur') : ($rev->customer_name ?? 'Connoisseur');
                                    $revRating = is_array($rev) ? ($rev['rating'] ?? 5) : ($rev->rating ?? 5);
                                    $revHeadline = is_array($rev) ? ($rev['headline'] ?? '') : ($rev->headline ?? '');
                                    $revComment = is_array($rev) ? ($rev['comment'] ?? '') : ($rev->comment ?? '');
                                    $revDate = is_array($rev) ? ($rev['date'] ?? 'Recently') : ($rev->created_at?->diffForHumans() ?? 'Recently');
                                @endphp
                                <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-dark-card border border-gold-subtle d-flex align-items-center justify-content-center text-gold small fw-bold" style="width: 32px; height: 32px;">
                                                {{ strtoupper(substr($revName, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h6 class="text-white small mb-0 fw-semibold">{{ $revName }}</h6>
                                                <span class="text-white-50" style="font-size: 0.72rem;">{{ $revDate }}</span>
                                            </div>
                                        </div>
                                        <div class="text-gold small">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star{{ $i <= (int)$revRating ? '-fill' : '' }}"></i>
                                            @endfor
                                        </div>
                                    </div>
                                    @if ($revHeadline)
                                        <h6 class="text-gold font-serif small mb-1">{{ $revHeadline }}</h6>
                                    @endif
                                    <p class="text-white-50 small mb-0">{{ $revComment }}</p>
                                </div>
                            @endforeach
                        @else
                            <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle text-center text-white-50 small">
                                <i class="bi bi-chat-heart text-gold fs-3 d-block mb-2"></i>
                                Be the first connoisseur to impart an impression of this formulation.
                            </div>
                        @endif
                    </div>

                    <!-- Right: Submit Review Form -->
                    <div class="col-lg-5">
                        <div class="p-4 rounded-3 bg-dark-surface border border-gold-subtle">
                            <h5 class="font-serif text-white mb-2">Impart Your Impression</h5>
                            <p class="text-white-50 small mb-4">Share your sensory experience of this formulation.</p>

                            <form action="{{ route('product.review', is_array($product) ? $product['id'] : $product->id) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label text-white-50 small">Rating</label>
                                    <select name="rating" class="form-select bg-dark-card border-dark-subtle text-white form-select-sm" required>
                                        <option value="5" selected>★★★★★ 5 Stars (Exceptional Sillage & Olfactory Harmony)</option>
                                        <option value="4">★★★★☆ 4 Stars (Very Good)</option>
                                        <option value="3">★★★☆☆ 3 Stars (Satisfactory)</option>
                                        <option value="2">★★☆☆☆ 2 Stars (Average)</option>
                                        <option value="1">★☆☆☆☆ 1 Star (Needs Improvement)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small">Your Name</label>
                                    <input type="text" name="customer_name" class="form-control bg-dark-card border-dark-subtle text-white form-control-sm" value="{{ old('customer_name', Auth::user()?->name ?? '') }}" placeholder="e.g. Madame Delacroix" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small">Impression Title (Optional)</label>
                                    <input type="text" name="headline" class="form-control bg-dark-card border-dark-subtle text-white form-control-sm" placeholder="e.g. Hypnotic longevity">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label text-white-50 small">Your Sensory Critique</label>
                                    <textarea name="comment" rows="4" class="form-control bg-dark-card border-dark-subtle text-white form-control-sm" placeholder="Detail the longevity, dry-down accords, and skin chemistry..." required></textarea>
                                </div>

                                <button type="submit" class="btn btn-luxe-gold btn-sm w-100 py-2">
                                    <i class="bi bi-pen me-1"></i> Submit Review
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Perfumes -->
            @if (!empty($related))
                <div class="mt-5 pt-5 border-top border-dark-subtle">
                    <div class="d-flex justify-content-between align-items-end mb-4">
                        <div>
                            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Harmonious Compositions</span>
                            <h3 class="font-serif text-white display-6 mb-0">You May Also Covet</h3>
                        </div>
                    </div>

                    <div class="row g-4">
                        @foreach ($related as $rel)
                            <div class="col-sm-6 col-lg-3">
                                <div class="perfume-card">
                                    <div class="perfume-card-img-wrap">
                                        <span class="card-badge {{ $rel['badge_class'] ?? 'badge-gold' }}">{{ $rel['badge'] }}</span>
                                        <img src="{{ $rel['image'] }}" alt="{{ $rel['name'] }}">
                                        <div class="card-quick-actions">
                                            <button type="button" class="btn btn-sm btn-luxe-gold flex-grow-1 add-to-cart-btn"
                                                data-id="{{ $rel['id'] }}"
                                                data-name="{{ $rel['name'] }}"
                                                data-price="{{ $rel['price'] }}"
                                                data-image="{{ $rel['image'] }}"
                                                data-size="{{ $rel['size'] }}">
                                                <i class="bi bi-bag-plus"></i> Add
                                            </button>
                                        </div>
                                    </div>
                                    <div class="perfume-card-body">
                                        <span class="perfume-brand">{{ $rel['brand'] }}</span>
                                        <a href="{{ route('product.detail', $rel['id']) }}" class="perfume-name">{{ $rel['name'] }}</a>
                                        <div class="perfume-price-wrap mt-auto">
                                            <span class="perfume-price">${{ number_format($rel['price'], 2) }}</span>
                                            <span class="text-gold small">{{ $rel['family'] }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@else
    <section class="py-5 text-center my-5">
        <div class="container py-5">
            <i class="bi bi-droplet-half text-gold fs-1 d-block mb-3"></i>
            <h3 class="font-serif text-white mb-2">No Fragrance Formulation Found</h3>
            <p class="text-white-50 mb-4">The requested fragrance is currently not in active rotation or is being prepared by our master perfumers.</p>
            <a href="{{ route('products.index') }}" class="btn btn-luxe-gold">Browse Fragrance Vault</a>
        </div>
    </section>
@endif

@endsection

