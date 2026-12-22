@extends('front.master')

@section('title', 'About Our Maison & Atelier | AURA Haute Parfumerie Paris')
@section('meta_description', 'Discover the heritage of AURA Haute Parfumerie. Handcrafted in Grasse with rare botanicals, noble woods, and French artisanal expertise since 1998.')

@section('content')

    <!-- About Page Hero -->
    <section class="py-5 border-bottom border-dark-subtle position-relative overflow-hidden" style="background: radial-gradient(circle at 50% 20%, rgba(197, 168, 128, 0.15) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container text-center py-5">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">L'Histoire & Le Savoir-Faire</span>
            <h1 class="font-serif text-white display-4 fw-bold mb-3">The Soul of French Haute Parfumerie</h1>
            <p class="text-white-50 mx-auto mb-0" style="max-width: 680px; line-height: 1.8; font-size: 1.05rem;">
                Born at 18 Place Vendôme, AURA elevates fragrance from an accessory into an intimate aura. We distill the world’s rarest botanicals with uncompromising French artisanal heritage.
            </p>
        </div>
    </section>

    <!-- Master Perfumer Philosophy Section -->
    <section class="py-5">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Our Core Philosophy</span>
                    <h2 class="font-serif text-white display-5 mb-4">Slow Extraction, Purest Concentration</h2>
                    <p class="text-white-50 mb-3" style="line-height: 1.8;">
                        In an era of rushed synthetic formulations, AURA preserves the ancient tradition of French perfume compounding. We collaborate with generational growers in Grasse who hand-pick Damask roses and jasmine petals at 5:00 AM before the morning sun evaporates their essential oils.
                    </p>
                    <p class="text-white-50 mb-4" style="line-height: 1.8;">
                        Every flacon contains between <strong>22% to 34% pure extrait concentration</strong>, allowing the fragrance to evolve intimately with the warmth of your skin over 24 hours.
                    </p>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="p-3 rounded bg-dark-card border border-dark-subtle">
                                <h4 class="font-serif text-gold mb-1">Grasse, France</h4>
                                <p class="text-white-50 small mb-0">Cradle of global perfumery where our flowers are nurtured and harvested.</p>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="p-3 rounded bg-dark-card border border-dark-subtle">
                                <h4 class="font-serif text-gold mb-1">30%+ Extraits</h4>
                                <p class="text-white-50 small mb-0">Unmatched oil density for enduring, hypnotic sillage without harsh synthetics.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="position-relative">
                        <img src="https://images.unsplash.com/photo-1615397349754-cfa2066a298e?auto=format&fit=crop&w=800&q=80" alt="Atelier Bottling" class="img-fluid rounded-4 shadow-lg border border-gold-subtle" style="width: 100%; max-height: 520px; object-fit: cover;">
                        <div class="p-4 rounded-3 position-absolute bottom-0 end-0 m-4 bg-dark-card border border-gold-subtle shadow-lg" style="max-width: 300px;">
                            <span class="text-gold small fw-bold text-uppercase d-block mb-1">Maison Creed</span>
                            <p class="text-white-50 small mb-0">"Perfume is poetry without words, captured in crystal and released in warmth."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Three Pillars of Craftsmanship -->
    <section class="py-5" style="background-color: #0e1014;">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Artisanal Pillars</span>
                <h2 class="font-serif text-white display-6 mb-2">The Architecture of Excellence</h2>
                <div class="mx-auto" style="width: 50px; height: 2px; background: var(--lux-gold-gradient);"></div>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 rounded-3 h-100 bg-dark-surface border border-dark-subtle">
                        <div class="d-inline-flex p-3 rounded-circle bg-dark-card border border-gold-subtle text-gold mb-4">
                            <i class="bi bi-flower1 fs-3"></i>
                        </div>
                        <h4 class="font-serif text-white mb-2">Rare Nocturnal Botanicals</h4>
                        <p class="text-white-50 small mb-0" style="line-height: 1.7;">
                            We source exclusively from sustainable, heritage-protected farms in Grasse, Calabria, and Madagascar, using petals collected during peak nocturnal bloom.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-3 h-100 bg-dark-surface border border-dark-subtle">
                        <div class="d-inline-flex p-3 rounded-circle bg-dark-card border border-gold-subtle text-gold mb-4">
                            <i class="bi bi-tree fs-3"></i>
                        </div>
                        <h4 class="font-serif text-white mb-2">Vintage Resins & Noble Woods</h4>
                        <p class="text-white-50 small mb-0" style="line-height: 1.7;">
                            Our Cambodian agarwood is aged for decades, producing smoky complexity that cannot be replicated by laboratory synthesizers.
                        </p>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="p-4 rounded-3 h-100 bg-dark-surface border border-dark-subtle">
                        <div class="d-inline-flex p-3 rounded-circle bg-dark-card border border-gold-subtle text-gold mb-4">
                            <i class="bi bi-gem fs-3"></i>
                        </div>
                        <h4 class="font-serif text-white mb-2">Hand-Numbered Flacons</h4>
                        <p class="text-white-50 small mb-0" style="line-height: 1.7;">
                            Each heavy crystal decanter is polished by master glass artisans in Normandy and adorned with a brushed metallic atomizer and real wax seal.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Maison Timeline -->
    <section class="py-5">
        <div class="container py-4">
            <div class="text-center mb-5">
                <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.2em; font-size: 0.75rem;">Our Journey</span>
                <h2 class="font-serif text-white display-6 mb-2">Milestones of Mastery</h2>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="p-4 rounded-3 bg-dark-surface border border-dark-subtle">
                        <div class="d-flex gap-4 pb-4 mb-4 border-bottom border-dark-subtle">
                            <span class="font-serif fs-3 text-gold fw-bold text-nowrap">1998</span>
                            <div>
                                <h5 class="text-white font-serif mb-1">Founding at Place Vendôme, Paris</h5>
                                <p class="text-white-50 small mb-0">Master Perfumer Jean-Luc Moreau opens the first bespoke perfume atelier for private commissions.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-4 pb-4 mb-4 border-bottom border-dark-subtle">
                            <span class="font-serif fs-3 text-gold fw-bold text-nowrap">2008</span>
                            <div>
                                <h5 class="text-white font-serif mb-1">Acquisition of Grasse Rose Fields</h5>
                                <p class="text-white-50 small mb-0">Securing generational organic soil to cultivate rare Centifolia roses and Grandiflorum jasmine exclusively for our formulas.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-4 pb-4 mb-4 border-bottom border-dark-subtle">
                            <span class="font-serif fs-3 text-gold fw-bold text-nowrap">2018</span>
                            <div>
                                <h5 class="text-white font-serif mb-1">The Extrait Noirs Breakthrough</h5>
                                <p class="text-white-50 small mb-0">Introduction of our signature 32% pure extraits line, winning the Haute Parfumerie Gold Medal in Geneva.</p>
                            </div>
                        </div>

                        <div class="d-flex gap-4">
                            <span class="font-serif fs-3 text-gold fw-bold text-nowrap">Today</span>
                            <div>
                                <h5 class="text-white font-serif mb-1">Global Private Salons</h5>
                                <p class="text-white-50 small mb-0">Flagships in Paris, London, New York, and Tokyo serving connoisseurs across 60 countries.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Explore -->
    <section class="py-5 text-center border-top border-dark-subtle" style="background-color: #090a0d;">
        <div class="container py-4">
            <h2 class="font-serif text-white display-5 mb-3">Begin Your Olfactory Journey</h2>
            <p class="text-white-50 mx-auto mb-4" style="max-width: 500px;">
                Experience the enduring magic of pure extraits. Complimentary luxury sample sets included with every order.
            </p>
            <div class="d-flex justify-content-center gap-3">
                <a href="{{ route('products.index') }}" class="btn-luxe-gold">
                    <span>Explore Collections</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
                <a href="{{ route('contact') }}" class="btn-luxe-outline">
                    <span>Speak with a Concierge</span>
                </a>
            </div>
        </div>
    </section>

@endsection

