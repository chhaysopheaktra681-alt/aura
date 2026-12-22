@extends('front.master')

@section('title', 'Curated Olfactory Realms | Collections | AURA Haute Parfumerie Paris')
@section('meta_description', 'Explore our curated fragrance collections. Handcrafted extrait thematic series, noble woods, and seasonal releases from the AURA atelier.')

@section('content')

    <!-- Collections Hero -->
    <section class="py-5 border-bottom border-dark-subtle position-relative overflow-hidden" style="background: radial-gradient(circle at 50% 20%, rgba(197, 168, 128, 0.15) 0%, rgba(12, 13, 16, 0.98) 75%);">
        <div class="container text-center py-5">
            <span class="text-gold text-uppercase fw-semibold" style="letter-spacing: 0.25em; font-size: 0.75rem;">Les Domaines Olfactifs</span>
            <h1 class="font-serif text-white display-4 fw-bold mb-3">Curated Fragrance Collections</h1>
            <p class="text-white-50 mx-auto mb-0" style="max-width: 680px; line-height: 1.8; font-size: 1.05rem;">
                Each collection represents a distinct creative universe formulated by our Master Perfumers, grouping flacons by mood, noble botanicals, and seasonal inspiration.
            </p>
        </div>
    </section>

    <!-- Collections Grid Section -->
    <section class="py-5" style="background-color: #0c0d10;">
        <div class="container py-4">
            <div class="row g-4">
                @forelse ($collections as $col)
                    <div class="col-md-6 col-lg-4">
                        <div class="card bg-dark-card border border-dark-subtle h-100 rounded-3 overflow-hidden d-flex flex-column transition-all" style="transition: transform 0.3s ease, border-color 0.3s ease;">
                            <div class="position-relative overflow-hidden" style="height: 260px;">
                                <img src="{{ $col->image_url }}" alt="{{ $col->name }}" class="w-100 h-100" style="object-fit: cover; transition: transform 0.6s ease;">
                                <div class="position-absolute top-0 end-0 p-3">
                                    <span class="badge bg-dark bg-opacity-75 text-gold border border-gold-subtle px-3 py-2">
                                        <i class="bi bi-droplet-half me-1"></i> {{ $col->products_count ?? 0 }} Formulations
                                    </span>
                                </div>
                            </div>
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <h3 class="font-serif text-white h4 mb-3">{{ $col->name }}</h3>
                                <div class="mt-auto">
                                    <a href="{{ route('collection.show', $col->slug) }}" class="btn btn-outline-gold w-100 py-2 d-flex align-items-center justify-content-center gap-2">
                                        <span>Explore Collection</span>
                                        <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="p-5 rounded-4 bg-dark-card border border-dark-subtle d-inline-block" style="max-width: 520px;">
                            <i class="bi bi-collection text-gold fs-1 d-block mb-3"></i>
                            <h4 class="font-serif text-white mb-2">New Collections in Formulation</h4>
                            <p class="text-white-50 small mb-4">
                                Our Master Noses in Grasse are currently curating the next seasonal vault. Explore our full perfume catalog in the meantime.
                            </p>
                            <a href="{{ route('products.index') }}" class="btn btn-gold py-2 px-4">
                                Browse All Fragrances
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection

