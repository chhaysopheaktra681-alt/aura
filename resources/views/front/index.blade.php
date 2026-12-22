@extends('front.master')

@section('title', 'AURA | Haute Parfumerie Paris - Artisanal Luxury Fragrances & Extraits')

@section('content')

    <!-- 1. Hero Section from Share Folder -->
    @include('front.share.hero')

    <!-- 2. Value Proposition Strip -->
    <section class="py-4 border-bottom border-dark-subtle" style="background-color: #0f1115;">
        <div class="container">
            <div class="row g-4 text-center">
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <i class="bi bi-droplet-half fs-3 text-gold"></i>
                        <div class="text-start">
                            <h6 class="mb-0 text-white small fw-bold text-uppercase" style="letter-spacing: 0.08em;">30%+ Pure Extraits</h6>
                            <span class="text-white-50" style="font-size: 0.75rem;">Concentrated artisanal elixirs</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <i class="bi bi-box2-heart fs-3 text-gold"></i>
                        <div class="text-start">
                            <h6 class="mb-0 text-white small fw-bold text-uppercase" style="letter-spacing: 0.08em;">Complimentary Samples</h6>
                            <span class="text-white-50" style="font-size: 0.75rem;">2 luxury vials with every bottle</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <i class="bi bi-airplane fs-3 text-gold"></i>
                        <div class="text-start">
                            <h6 class="mb-0 text-white small fw-bold text-uppercase" style="letter-spacing: 0.08em;">Global Express Delivery</h6>
                            <span class="text-white-50" style="font-size: 0.75rem;">Free shipping over $150</span>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <i class="bi bi-shield-check fs-3 text-gold"></i>
                        <div class="text-start">
                            <h6 class="mb-0 text-white small fw-bold text-uppercase" style="letter-spacing: 0.08em;">Grasse Atelier Certified</h6>
                            <span class="text-white-50" style="font-size: 0.75rem;">100% authentic French heritage</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Curated Collections Showcase -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Olfactory Realms</span>
                <h2 class="font-serif text-white display-6 mb-2">Curated Collections</h2>
                <div class="mx-auto" style="width: 50px; height: 2px; background: var(--lux-gold-gradient);"></div>
            </div>

            <div class="row g-4">
                @forelse ($collections as $col)
                    <div class="col-md-6 col-lg-3">
                        <a href="{{ route('collection.show', $col['slug']) }}" class="collection-card d-block text-decoration-none">
                            <img src="{{ $col['image'] }}" alt="{{ $col['name'] }}" style="width: 100%; height: 280px; object-fit: cover;">
                            <div class="collection-overlay">
                                <span class="badge badge-gold align-self-start mb-2">{{ $col['count'] }}</span>
                                <h4 class="font-serif text-white mb-2">{{ $col['name'] }}</h4>
                                <span class="text-gold small fw-semibold text-uppercase" style="letter-spacing: 0.1em;">
                                    Explore Realm <i class="bi bi-arrow-right ms-1"></i>
                                </span>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12 text-center py-4">
                        <p class="text-white-50 small mb-0">New seasonal collections are currently being formulated in our Grasse atelier.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 4. Featured Best Sellers Grid -->
    <section class="py-5" style="background-color: #0e1014;">
        <div class="container py-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-5">
                <div>
                    <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Most Coveted Scents</span>
                    <h2 class="font-serif text-white display-6 mb-0">The Masterpiece Vault</h2>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="{{ route('products.index') }}" class="btn-luxe-outline btn-sm">
                        <span>Browse Entire Vault ({{ count($perfumes) }})</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @forelse ($featured as $perfume)
                    <div class="col-sm-6 col-lg-3">
                        <div class="perfume-card">
                            <!-- Image Wrap & Badges -->
                            <div class="perfume-card-img-wrap">
                                <span class="card-badge {{ $perfume['badge_class'] ?? 'badge-gold' }}">{{ $perfume['badge'] }}</span>
                                <button type="button" class="wishlist-btn" data-id="{{ $perfume['id'] }}" data-name="{{ $perfume['name'] }}" title="Save to wishlist">
                                    <i class="bi bi-heart"></i>
                                </button>
                                <img src="{{ $perfume['image'] }}" alt="{{ $perfume['name'] }}" loading="lazy">

                                <!-- Quick Actions Overlay on Hover -->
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
                @empty
                    <div class="col-12 text-center py-5 bg-dark-card rounded-3 border border-dark-subtle p-4">
                        <i class="bi bi-droplet-half text-gold fs-1 d-block mb-3"></i>
                        <h5 class="font-serif text-white mb-2">The Vault Is Preparing New Formulations</h5>
                        <p class="text-white-50 small mb-3">Our master perfumers are curating the next limited reserve flacons.</p>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-gold btn-sm">Browse Catalogue</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- 5. Editorial Slide Carousel from Share Folder -->
    @include('front.share.slide')

    <!-- 6. The Scent Pyramid & Art of Extraction Section -->
    <section class="py-5" style="background-color: #0b0c0f;">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Haute Perfumery Science</span>
                    <h2 class="font-serif text-white display-5 mb-4">The Olfactory Pyramid</h2>
                    <p class="text-white-50 mb-4" style="line-height: 1.8;">
                        Fragrance is an unfolding narrative composed of three distinct movements. As body heat awakens the rare botanicals, each tier reveals itself in choreographed harmony over 24 hours.
                    </p>

                    <div class="pyramid-box">
                        <!-- Top Tier -->
                        <div class="pyramid-tier">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="pyramid-tier-title">1. The Head Notes (Top)</h5>
                                <span class="pyramid-tier-time">0 - 30 Minutes</span>
                            </div>
                            <p class="text-white-50 small mb-1">The first impression: sparkling, volatile essences that awaken the senses.</p>
                            <div class="pyramid-notes-list">
                                <i class="bi bi-sparkles text-gold me-1"></i> Calabrian Bergamot, Saffron, Tunisian Neroli, Ambrette
                            </div>
                        </div>

                        <!-- Heart Tier -->
                        <div class="pyramid-tier" style="border-left-color: var(--lux-gold-light);">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="pyramid-tier-title">2. The Heart Notes</h5>
                                <span class="pyramid-tier-time">30 Min - 6 Hours</span>
                            </div>
                            <p class="text-white-50 small mb-1">The true character: opulent florals, rich spices, and resonant botanicals.</p>
                            <div class="pyramid-notes-list">
                                <i class="bi bi-flower1 text-gold me-1"></i> Grasse Damask Rose, Nocturnal Jasmine, Cacao Orchid
                            </div>
                        </div>

                        <!-- Base Tier -->
                        <div class="pyramid-tier" style="border-left-color: #ffffff;">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="pyramid-tier-title">3. The Base Notes (Dry Down)</h5>
                                <span class="pyramid-tier-time">6 - 24+ Hours</span>
                            </div>
                            <p class="text-white-50 small mb-1">The eternal signature: noble woods, ancient amber, and skin musks.</p>
                            <div class="pyramid-notes-list">
                                <i class="bi bi-tree text-gold me-1"></i> Smoked Agarwood, Mysore Sandalwood, Bourbon Amber, Leather
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="{{ asset('assets/images/s_collection.jpg') }}" alt="Extraction of Perfume" class="img-fluid rounded-4 shadow-lg border border-gold-subtle" style="width: 100%; max-height: 700px; object-fit: cover;">
                        <div class="p-4 rounded-3 position-absolute bottom-0 start-0 m-4 bg-dark-card border border-gold-subtle shadow-lg" style="max-width: 320px;">
                            <h6 class="font-serif text-gold mb-1">Grasse Harvest Reserve</h6>
                            <p class="text-white-50 small mb-0">Petals hand-harvested at 5:00 AM before dawn to preserve maximum essential oil potency.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Interactive Scent Finder Quiz Section -->
    <section class="py-5" id="scentFinderSection">
        <div class="container py-4">
            <div class="quiz-wrapper">
                <div class="row align-items-center g-4">
                    <div class="col-lg-5">
                        <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">AI Scent Sommelier</span>
                        <h2 class="font-serif text-white display-6 mb-3">Find Your Signature Essence</h2>
                        <p class="text-white-50 mb-4" style="line-height: 1.7;">
                            Answer one simple question about your personal aura, and our olfactory algorithm will reveal your bespoke fragrance counterpart.
                        </p>

                        <label class="text-white small fw-bold text-uppercase mb-3 d-block" style="letter-spacing: 0.1em;">What energy do you wish to project?</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <button type="button" class="quiz-option-btn w-100 active" data-mood="mysterious">
                                    <i class="bi bi-moon-stars text-gold d-block fs-4 mb-1"></i>
                                    <span>Mysterious & Deep</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="quiz-option-btn w-100" data-mood="sensual">
                                    <i class="bi bi-heart text-gold d-block fs-4 mb-1"></i>
                                    <span>Sensual & Romantic</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="quiz-option-btn w-100" data-mood="refined">
                                    <i class="bi bi-gem text-gold d-block fs-4 mb-1"></i>
                                    <span>Refined & Intellectual</span>
                                </button>
                            </div>
                            <div class="col-6">
                                <button type="button" class="quiz-option-btn w-100" data-mood="fresh">
                                    <i class="bi bi-tsunami text-gold d-block fs-4 mb-1"></i>
                                    <span>Fresh & Luminous</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Result Card Column -->
                    <div class="col-lg-7">
                        <div id="scentQuizResult" class="p-4 rounded-3 border border-dark-subtle" style="background: rgba(12, 13, 16, 0.75);">
                            <div class="row align-items-center g-4">
                                <div class="col-md-4 text-center">
                                    <img src="https://images.unsplash.com/photo-1592945403244-b3fbafd7f539?auto=format&fit=crop&w=400&q=80" alt="Oud Royale" class="img-fluid rounded border border-gold-subtle" style="max-height: 200px; object-fit: cover;">
                                </div>
                                <div class="col-md-8">
                                    <span class="badge badge-gold mb-2">Your Bespoke Match</span>
                                    <h4 class="font-serif text-white mb-1">Oud Royale Extrait</h4>
                                    <p class="text-gold small mb-2">Woody Oriental • Smoked Agarwood, Saffron & Amber</p>
                                    <p class="text-white-50 small mb-3">Masterfully balanced for enigmatic evenings. Hand-distilled with vintage Cambodian agarwood.</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="fs-5 fw-bold text-white">$245.00</span>
                                        <a href="{{ route('product.detail', 1) }}" class="btn btn-sm btn-luxe-gold">Discover Fragrance</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 8. Master Perfumer's Signature Blend Banner -->
    <section class="py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #16181f 0%, #101217 100%); border-top: 1px solid var(--lux-gold-border); border-bottom: 1px solid var(--lux-gold-border);">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-8">
                    <span class="badge badge-gold mb-3">Limited Vintage Harvest • 2025</span>
                    <h2 class="font-serif text-white display-5 fw-bold mb-3">
                        The Master Perfumer’s <span class="text-gold">Private Vault</span>
                    </h2>
                    <p class="text-white-50 fs-6 pe-lg-5 mb-4" style="line-height: 1.8;">
                        Formulated by Master Nose Jean-Luc Moreau using a single 1982 barrel of distilled Mysore sandalwood and Himalayan ambergris. Only 500 numbered crystal flacons exist worldwide.
                    </p>
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a href="{{ route('product.detail', 4) }}" class="btn-luxe-gold">
                            <i class="bi bi-key-fill"></i> Inquire for Allocation
                        </a>
                        <span class="text-white-50 small">
                            <i class="bi bi-hourglass-split text-gold me-1"></i> Only 84 Bottles Remaining
                        </span>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <img src="https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=600&q=80" alt="Private Reserve" class="img-fluid rounded-3 border border-gold-subtle shadow-lg" style="max-height: 320px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- 9. Press Accolades & Testimonials -->
    <section class="py-5" style="background-color: #0b0c0f;">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Critic Acclaim</span>
                <h2 class="font-serif text-white display-6 mb-2">Echoes in High Society</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 rounded-3 h-100 bg-dark-card border border-dark-subtle d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-warning mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <blockquote class="text-white font-serif fs-5 mb-3" style="line-height: 1.6;">
                                "Aura has rewritten modern haute perfumery. Oud Royale has the longest, most hypnotic sillage of any fragrance this decade."
                            </blockquote>
                        </div>
                        <div class="d-flex align-items-center gap-3 pt-3 border-top border-dark-subtle">
                            <div>
                                <h6 class="text-gold mb-0 small text-uppercase fw-bold">VOGUE FRANCE</h6>
                                <span class="text-white-50" style="font-size:0.75rem;">Beauty & Luxury Editor</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-3 h-100 bg-dark-card border border-dark-subtle d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-warning mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <blockquote class="text-white font-serif fs-5 mb-3" style="line-height: 1.6;">
                                "Santal Céleste is quiet luxury bottled. A masterclass in subtlety that commands attention in every boardroom and salon."
                            </blockquote>
                        </div>
                        <div class="d-flex align-items-center gap-3 pt-3 border-top border-dark-subtle">
                            <div>
                                <h6 class="text-gold mb-0 small text-uppercase fw-bold">GQ MAGAZINE</h6>
                                <span class="text-white-50" style="font-size:0.75rem;">Fragrance of the Year</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-3 h-100 bg-dark-card border border-dark-subtle d-flex flex-column justify-content-between">
                        <div>
                            <div class="text-warning mb-3">
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                                <i class="bi bi-star-fill"></i>
                            </div>
                            <blockquote class="text-white font-serif fs-5 mb-3" style="line-height: 1.6;">
                                "Unapologetically opulent. The extraction density means two sprays linger effortlessly well into the next evening."
                            </blockquote>
                        </div>
                        <div class="d-flex align-items-center gap-3 pt-3 border-top border-dark-subtle">
                            <div>
                                <h6 class="text-gold mb-0 small text-uppercase fw-bold">HARPER'S BAZAAR</h6>
                                <span class="text-white-50" style="font-size:0.75rem;">Haute Perfume Guild</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

