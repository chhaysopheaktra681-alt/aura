@extends('front.master')

@section('title', '404 Essence Not Found | AURA Haute Parfumerie Paris')

@section('content')
<section class="py-5 d-flex align-items-center min-vh-75" style="background: radial-gradient(circle at 50% 30%, rgba(197, 168, 128, 0.08) 0%, rgba(10, 11, 15, 0.98) 70%);">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7 col-md-9 text-center">
                <!-- Compass / Scent Archive Icon -->
                <div class="mb-4 d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 90px; height: 90px; background: rgba(197, 168, 128, 0.1); border: 2px solid rgba(197, 168, 128, 0.35); box-shadow: 0 0 35px rgba(197, 168, 128, 0.2);">
                    <i class="bi bi-compass text-gold display-5"></i>
                </div>

                <!-- Error Badge -->
                <div class="mb-3">
                    <span class="badge border border-gold-subtle px-3 py-2 text-uppercase fw-semibold" style="letter-spacing: 0.18em; font-size: 0.75rem; background: rgba(197, 168, 128, 0.12); color: #e4d1b5;">
                        HTTP 404 &bull; Olfactory Formulation Untraceable
                    </span>
                </div>

                <!-- Headline -->
                <h1 class="font-serif text-white display-5 fw-bold mb-3">This Essence Has Evaporated</h1>

                <!-- Body Text -->
                <p class="text-white-50 lead fs-6 mb-4 px-md-4" style="line-height: 1.8;">
                    The bespoke flacon, private vintage allocation, or archive page you are seeking does not exist or has been retired into our private vaults in Grasse, France.
                </p>

                <!-- Recommendation Box -->
                <div class="p-4 rounded-3 text-start mb-5 border border-dark-subtle shadow-sm" style="background: #141720;">
                    <div class="d-flex align-items-center justify-content-between pb-2 mb-3 border-bottom border-dark-subtle">
                        <span class="text-gold small text-uppercase fw-bold" style="letter-spacing: 0.1em;">
                            <i class="bi bi-stars me-1"></i> Recommended Sanctuary Pathways
                        </span>
                        <span class="badge bg-secondary bg-opacity-25 text-white-50 small px-2 py-1">Archives</span>
                    </div>

                    <div class="row g-3 small">
                        <div class="col-md-4">
                            <a href="{{ route('products.index') }}" class="text-decoration-none d-block p-2 rounded border border-dark-subtle text-center text-white" style="background: #181b24;">
                                <i class="bi bi-gem text-gold d-block fs-5 mb-1"></i>
                                <span class="fw-semibold">All Perfumes</span>
                                <div class="text-white-50" style="font-size: 0.75rem;">Full Atelier Catalogue</div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('collections') }}" class="text-decoration-none d-block p-2 rounded border border-dark-subtle text-center text-white" style="background: #181b24;">
                                <i class="bi bi-grid-fill text-gold d-block fs-5 mb-1"></i>
                                <span class="fw-semibold">Collections</span>
                                <div class="text-white-50" style="font-size: 0.75rem;">Thematic Series</div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('contact') }}" class="text-decoration-none d-block p-2 rounded border border-dark-subtle text-center text-white" style="background: #181b24;">
                                <i class="bi bi-chat-heart text-gold d-block fs-5 mb-1"></i>
                                <span class="fw-semibold">Concierge</span>
                                <div class="text-white-50" style="font-size: 0.75rem;">Personal Scent Advice</div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Action Navigation Buttons -->
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-luxe-gold px-4 py-2 text-uppercase fw-semibold d-inline-flex align-items-center gap-2" style="font-size: 0.85rem; letter-spacing: 0.08em;">
                        <i class="bi bi-house-door"></i> Return to Atelier
                    </a>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-gold px-4 py-2 text-uppercase fw-semibold d-inline-flex align-items-center gap-2" style="font-size: 0.85rem; letter-spacing: 0.08em;">
                        <i class="bi bi-bag"></i> Browse Fragrances
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

