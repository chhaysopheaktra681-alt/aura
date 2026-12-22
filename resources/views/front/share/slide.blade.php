<!-- Featured Fragrance Slider / Carousel -->
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Curated Masterpieces</span>
            <h2 class="font-serif text-white display-6 mb-0">The Signature Gallery</h2>
        </div>
        <div class="d-none d-md-block">
            <a href="{{ route('products.index') }}" class="btn-luxe-outline btn-sm">
                <span>View Full Vault</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div id="luxeCarousel" class="carousel slide luxe-carousel shadow-lg" data-bs-ride="carousel" data-bs-interval="6500">
        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#luxeCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#luxeCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#luxeCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <!-- Slides Inner -->
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="luxe-slide-item" style="background-image: url('https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=1600&q=80');">
                    <div class="luxe-slide-overlay"></div>
                    <div class="container position-relative py-5">
                        <div class="row align-items-center">
                            <div class="col-lg-7 p-4 p-md-5">
                                <span class="badge badge-gold mb-3">Award-Winning Scent 2025</span>
                                <h1 class="display-4 font-serif text-white fw-bold mb-2">Santal Céleste</h1>
                                <p class="text-gold mb-3 fs-5">Australian Mysore Sandalwood • Egyptian Papyrus • Iris</p>
                                <p class="text-white-50 mb-4 pe-lg-5" style="max-width: 520px; line-height: 1.7;">
                                    A soothing yet deeply magnetic elixir. Creamy sustainable sandalwood layered with fresh green cardamom and powdery Florentine iris for effortless grace.
                                </p>
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span class="fs-3 fw-bold text-white font-serif me-3">$210.00</span>
                                    <a href="{{ route('product.detail', 3) }}" class="btn-luxe-gold">
                                        <i class="bi bi-eye"></i> View Scent Profile
                                    </a>
                                    <button type="button" class="btn btn-luxe-outline add-to-cart-btn"
                                        data-id="3"
                                        data-name="Santal Céleste"
                                        data-price="210"
                                        data-image="https://images.unsplash.com/photo-1523293182086-7651a899d37f?auto=format&fit=crop&w=400&q=80"
                                        data-size="100ml / 3.4 FL.OZ.">
                                        <i class="bi bi-bag-plus"></i> Quick Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="luxe-slide-item" style="background-image: url('https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=1600&q=80');">
                    <div class="luxe-slide-overlay"></div>
                    <div class="container position-relative py-5">
                        <div class="row align-items-center">
                            <div class="col-lg-7 p-4 p-md-5">
                                <span class="badge badge-rose mb-3">Trending Nocturnal Floral</span>
                                <h1 class="display-4 font-serif text-white fw-bold mb-2">Fleur de Soir</h1>
                                <p class="text-gold mb-3 fs-5">Night-blooming Jasmine • Grasse Tuberose • Cashmere</p>
                                <p class="text-white-50 mb-4 pe-lg-5" style="max-width: 520px; line-height: 1.7;">
                                    Capturing the mystery of petals unfolding under starlight. Intoxicating white florals bathed in velvety cashmere and warm Madagascar vanilla.
                                </p>
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span class="fs-3 fw-bold text-white font-serif me-3">$195.00</span>
                                    <a href="{{ route('product.detail', 2) }}" class="btn-luxe-gold">
                                        <i class="bi bi-eye"></i> View Scent Profile
                                    </a>
                                    <button type="button" class="btn btn-luxe-outline add-to-cart-btn"
                                        data-id="2"
                                        data-name="Fleur de Soir"
                                        data-price="195"
                                        data-image="https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=400&q=80"
                                        data-size="50ml / 1.7 FL.OZ.">
                                        <i class="bi bi-bag-plus"></i> Quick Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="luxe-slide-item" style="background-image: url('https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=1600&q=80');">
                    <div class="luxe-slide-overlay"></div>
                    <div class="container position-relative py-5">
                        <div class="row align-items-center">
                            <div class="col-lg-7 p-4 p-md-5">
                                <span class="badge badge-dark mb-3">Limited Édition • 500 Decanters</span>
                                <h1 class="display-4 font-serif text-white fw-bold mb-2">Soleil Noir</h1>
                                <p class="text-gold mb-3 fs-5">Black Truffle • Jamaican Rum • Golden Amber</p>
                                <p class="text-white-50 mb-4 pe-lg-5" style="max-width: 520px; line-height: 1.7;">
                                    An opulent clash of bitter dark chocolate, barrel-aged rum, and smoky amber. A fragrance formulated strictly for high-society evenings and bold spirits.
                                </p>
                                <div class="d-flex flex-wrap align-items-center gap-3">
                                    <span class="fs-3 fw-bold text-white font-serif me-3">$260.00</span>
                                    <a href="{{ route('product.detail', 4) }}" class="btn-luxe-gold">
                                        <i class="bi bi-eye"></i> View Scent Profile
                                    </a>
                                    <button type="button" class="btn btn-luxe-outline add-to-cart-btn"
                                        data-id="4"
                                        data-name="Soleil Noir"
                                        data-price="260"
                                        data-image="https://images.unsplash.com/photo-1594035910387-fea47794261f?auto=format&fit=crop&w=400&q=80"
                                        data-size="100ml / 3.4 FL.OZ.">
                                        <i class="bi bi-bag-plus"></i> Quick Add
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#luxeCarousel" data-bs-slide="prev" aria-label="Previous Slide">
            <i class="bi bi-chevron-left fs-4"></i>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#luxeCarousel" data-bs-slide="next" aria-label="Next Slide">
            <i class="bi bi-chevron-right fs-4"></i>
        </button>
    </div>
</div>

